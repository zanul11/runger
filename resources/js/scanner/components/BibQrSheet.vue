<script setup>
import { computed } from 'vue';
import qrcode from 'qrcode-generator';
import { categoryName } from '../store.js';
import Icon from './Icon.vue';

/**
 * Kartu ala BIB + QR nomor BIB (isi QR = nomor BIB, sama dengan QR yang tercetak di BIB),
 * untuk peserta yang BIB-nya hilang / rusak: bisa di-scan marshal atau kiosk Cek Hasil.
 * Dibuat di HP (offline).
 */
const props = defineProps({ p: { type: Object, required: true } });
const emit = defineEmits(['close']);

const GENDER = { M: 'Laki-laki', F: 'Perempuan' };
// Warna kategori sama dengan kiosk Cek BIB: 15K merah, 7K hijau.
const cat = computed(() => categoryName(props.p.category_id));
const color = computed(() => (/15/.test(cat.value) ? '#b81d27' : '#3f7356'));

const qr = computed(() => {
    const q = qrcode(0, 'M');
    q.addData(String(props.p.bib));
    q.make();
    const n = q.getModuleCount();
    let d = '';
    for (let y = 0; y < n; y++) {
        for (let x = 0; x < n; x++) {
            if (q.isDark(y, x)) d += `M${x + 2} ${y + 2}h1v1h-1z`;
        }
    }
    return { size: n + 4, d };
});
</script>

<template>
    <div class="scrim" @click="emit('close')"></div>
    <section class="sheet" role="dialog" aria-modal="true" aria-label="QR BIB">
        <div class="sheet-grip"></div>
        <article class="bibcard" :style="{ '--cat': color }">
            <header>
                <span>GERUNG TRAIL RUN 2026</span>
                <b>{{ cat }}</b>
            </header>
            <div class="bibcard-num num">{{ p.bib }}</div>
            <div class="bibcard-name">{{ p.name }}</div>
            <div class="bibcard-meta">{{ GENDER[p.gender] ?? '' }}<template v-if="p.registration_number"> · {{ p.registration_number }}</template></div>
            <svg class="bibcard-qr" :viewBox="`0 0 ${qr.size} ${qr.size}`" shape-rendering="crispEdges" role="img" :aria-label="`QR BIB ${p.bib}`">
                <rect :width="qr.size" :height="qr.size" fill="#fff" />
                <path :d="qr.d" fill="#000" />
            </svg>
            <small>Scan QR ini sama seperti QR di BIB</small>
        </article>
        <button class="btn lg block" style="margin-top: 12px" @click="emit('close')"><Icon name="x" :size="20" /> Tutup</button>
    </section>
</template>

<style scoped>
.bibcard { display: grid; justify-items: center; gap: 4px; padding: 0 0 16px; border-radius: 22px; overflow: hidden; background: #fff; color: #141414; border: 3px solid var(--cat); }
.bibcard header { width: 100%; display: flex; justify-content: space-between; align-items: center; padding: 10px 16px; background: var(--cat); color: #fff; font-size: 12px; font-weight: 800; letter-spacing: .08em; }
.bibcard header b { font-size: 18px; letter-spacing: 0; }
.bibcard-num { margin-top: 6px; font-size: 64px; line-height: 1; font-weight: 900; color: var(--cat); }
.bibcard-name { padding: 0 16px; font-size: 20px; font-weight: 800; text-align: center; text-transform: uppercase; }
.bibcard-meta { font-size: 13px; color: #555; font-weight: 600; }
.bibcard-qr { width: min(64vw, 260px); height: auto; margin-top: 8px; }
.bibcard small { font-size: 12px; color: #666; font-weight: 600; }
</style>
