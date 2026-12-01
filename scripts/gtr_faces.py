"""Pencarian foto race GTR pakai wajah (selfie) — OpenCV YuNet (deteksi) + SFace (embedding 128-d).

  index  <files.jsonl> <faces.jsonl>   ambil foto dari Drive, simpan embedding wajah (resumable)
  build  <faces.jsonl> <index.npz>     gabung jadi satu matriks untuk pencarian cepat
  search <index.npz> <selfie.jpg>      → JSON {"ok":bool, "photos":[{"id":drive_id,"score":..}]}

Selfie tidak disimpan oleh skrip ini; pemanggil yang menghapus file sementaranya.
"""
import base64, json, os, sys, time, urllib.request

import cv2
import numpy as np

HERE = os.path.dirname(os.path.abspath(__file__))
MODELS = os.path.join(HERE, '..', 'storage', 'app', 'gtr-faces')
DET = os.path.join(MODELS, 'face_detection_yunet_2023mar.onnx')
REC = os.path.join(MODELS, 'face_recognition_sface_2021dec.onnx')
MATCH = 0.55  # ambang cosine SFace; dikalibrasi dari foto race (kacamata hitam bikin skor orang lain bisa ~0.5)


def engines():
    cv2.setNumThreads(1)
    return cv2.FaceDetectorYN.create(DET, '', (320, 320), 0.8, 0.3, 5000), cv2.FaceRecognizerSF.create(REC, '')


def faces(det, rec, img, min_px):
    h, w = img.shape[:2]
    det.setInputSize((w, h))
    _, found = det.detect(img)
    out = []
    for f in (found if found is not None else []):
        if min(f[2], f[3]) < min_px:
            continue
        emb = rec.feature(rec.alignCrop(img, f)).flatten().astype(np.float32)
        emb /= np.linalg.norm(emb) or 1
        out.append((f, emb))
    return out


def cmd_index(src, dst):
    done = set()
    if os.path.exists(dst):
        done = {json.loads(l)['id'] for l in open(dst)}
    todo = [json.loads(l) for l in open(src) if l.strip()]
    todo = [r for r in todo if r['id'] not in done]
    det, rec = engines()
    print(f"{len(done)} selesai, {len(todo)} sisa", flush=True)
    for i, r in enumerate(todo, 1):
        t = time.time(); row = {'id': r['id']}
        try:
            data = urllib.request.urlopen(f"https://drive.google.com/thumbnail?id={r['id']}&sz=w1600", timeout=90).read()
            img = cv2.imdecode(np.frombuffer(data, np.uint8), cv2.IMREAD_COLOR)
            row['faces'] = [{'box': [int(v) for v in f[:4]], 'emb': base64.b64encode(e.astype(np.float16).tobytes()).decode()}
                            for f, e in faces(det, rec, img, 36)]
        except Exception as e:
            row['error'] = str(e)[:200]
        with open(dst, 'a') as fh:
            fh.write(json.dumps(row) + '\n')
        if i % 25 == 0:
            print(f"{i}/{len(todo)} {len(row.get('faces', []))} wajah {time.time() - t:.1f}s", flush=True)
    print('SELESAI', flush=True)


def cmd_build(src, dst):
    ids, embs = [], []
    for l in open(src):
        r = json.loads(l)
        for f in r.get('faces', []):
            ids.append(r['id'])
            embs.append(np.frombuffer(base64.b64decode(f['emb']), np.float16).astype(np.float32))
    np.savez(dst + '.tmp.npz', ids=np.array(ids), embs=np.array(embs, np.float32))
    os.replace(dst + '.tmp.npz', dst)
    print(f"{len(embs)} wajah dari {len(set(ids))} foto")


def cmd_search(index, selfie):
    img = cv2.imread(selfie, cv2.IMREAD_COLOR)
    if img is None:
        return print(json.dumps({'ok': False, 'error': 'image'}))
    s = 1280 / max(img.shape[:2])
    if s < 1:
        img = cv2.resize(img, None, fx=s, fy=s)
    det, rec = engines()
    found = faces(det, rec, img, 40)
    if not found:
        return print(json.dumps({'ok': False, 'error': 'noface'}))
    _, me = max(found, key=lambda x: x[0][2] * x[0][3])  # wajah terbesar = pemilik selfie
    # Selfie kamera depan sering ter-mirror: cocokkan juga versi dibalik, ambil skor terbaik.
    flipped = faces(det, rec, cv2.flip(img, 1), 40)
    ix = np.load(index)
    sims = ix['embs'] @ me
    if flipped:
        sims = np.maximum(sims, ix['embs'] @ max(flipped, key=lambda x: x[0][2] * x[0][3])[1])
    best = {}
    for pid, sc in zip(ix['ids'][sims >= MATCH], sims[sims >= MATCH]):
        best[pid] = max(best.get(pid, 0), float(sc))
    photos = sorted(({'id': str(k), 'score': round(v, 3)} for k, v in best.items()), key=lambda x: -x['score'])
    print(json.dumps({'ok': True, 'photos': photos[:300]}))


if __name__ == '__main__':
    {'index': cmd_index, 'build': cmd_build, 'search': cmd_search}[sys.argv[1]](*sys.argv[2:])
