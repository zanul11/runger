<script setup>
import { computed, nextTick, onMounted, ref } from 'vue';
import { dropbagLookup, dropbagStore, dropbagReturn, rosterList, categoryName, state } from '../store.js';
import { feedback, unlockAudio } from '../feedback.js';
import { formatTime } from '../clock.js';
import Icon from './Icon.vue';
import QrReader from './QrReader.vue';
import DropbagHistory from './DropbagHistory.vue';

/**
 * Meja drop bag (role dropbag / admin), wajib online:
 *  1. input  — scan QR BIB / e-ticket, atau ketik BIB / cari nama
 *  2. detail — belum titip: isi nomor drop bag → Simpan · sudah titip: tampil nomor drop bag,
 *              jam & petugas, tombol "Serahkan kembali" (setelah finish) / "Ubah nomor"
 */
const step = ref('input');       // input | loading | detail | saving
const inputMode = ref(readMode());   // qr | search
const query = ref('');
const roster = ref([]);
const searchBox = ref(null);
const numberBox = ref(null);
const history = ref(false);
const found = ref(null);
const number = ref('');
const editing = ref(false);
const error = ref(null);

function readMode() {
    try { return localStorage.getItem('gtr-dropbag-mode') === 'search' ? 'search' : 'qr'; } catch { return 'qr'; }
}
function setMode(m) {
    inputMode.value = m;
    try { localStorage.setItem('gtr-dropbag-mode', m); } catch { /* abaikan */ }
    if (m === 'search') setTimeout(() => searchBox.value?.focus(), 50);
}

onMounted(async () => {
    roster.value = await rosterList();
});

const fold = (s) => String(s ?? '').normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase().replace(/\s+/g, ' ').trim();

/** Ketik nomor BIB (angka) atau nama peserta — dari data di HP. */
const results = computed(() => {
    const q = fold(query.value);
    if (q.length < 2) return [];
    return roster.value
        .map((p) => {
            const name = fold(p.name);
            const score = String(p.bib) === q ? 0
                : name.startsWith(q) ? 1
                    : name.split(' ').some((w) => w.startsWith(q)) ? 2
                        : name.includes(q) || String(p.bib).startsWith(q) ? 3 : -1;
            return { p, score };
        })
        .filter((r) => r.score >= 0)
        .sort((a, b) => a.score - b.score || a.p.name.localeCompare(b.p.name))
        .slice(0, 30)
        .map((r) => r.p);
});

const STATUS = {
    empty: { cls: 'available', icon: 'package', title: 'Belum titip drop bag', sub: 'Isi nomor drop bag lalu simpan.' },
    stored: { cls: 'already', icon: 'package', title: 'Drop bag DITITIPKAN', sub: null },
    returned: { cls: 'available', icon: 'check-circle', title: 'Drop bag sudah diambil kembali', sub: null },
    not_paid: { cls: 'not_paid', icon: 'alert', title: 'Pendaftaran belum lunas', sub: 'Arahkan peserta ke panitia.' },
    not_found: { cls: 'not_found', icon: 'x-circle', title: 'Peserta tidak ditemukan', sub: 'Cek lagi nomor BIB / QR.' },
    invalid: { cls: 'invalid', icon: 'x-circle', title: 'Kode tidak valid', sub: 'Scan QR BIB / e-ticket, atau ketik nomor BIB.' },
};
const SOUND = { empty: 'ok', stored: 'already', returned: 'already', not_paid: 'wrong' };
const GENDER = { M: 'Laki-laki', F: 'Perempuan' };

const p = computed(() => found.value?.participant ?? null);
const status = computed(() => STATUS[found.value?.status] ?? STATUS.not_found);
const infoText = computed(() => {
    const x = p.value;
    if (!x) return null;
    if (found.value.status === 'stored') {
        return [x.dropbag_at_ms && `Dititip ${formatTime(x.dropbag_at_ms)}`, x.dropbag_by && `oleh ${x.dropbag_by}`].filter(Boolean).join(' · ');
    }
    if (found.value.status === 'returned') {
        return [x.dropbag_returned_at_ms && `Diambil ${formatTime(x.dropbag_returned_at_ms)}`, x.dropbag_returned_by && `oleh ${x.dropbag_returned_by}`].filter(Boolean).join(' · ');
    }
    return null;
});
const showForm = computed(() => found.value?.status === 'empty' || found.value?.status === 'returned' || editing.value);

async function lookup(raw) {
    unlockAudio();
    error.value = null;
    step.value = 'loading';
    try {
        found.value = await dropbagLookup(raw);
    } catch (e) {
        step.value = 'input';
        error.value = e.message || 'Tidak ada koneksi ke server.';
        feedback('unknown');
        return;
    }
    editing.value = false;
    number.value = '';
    feedback(SOUND[found.value.status] ?? 'unknown');
    step.value = 'detail';
    if (found.value.status === 'empty') nextTick(() => numberBox.value?.focus());
}

async function run(fn, okMsg) {
    error.value = null;
    step.value = 'saving';
    try {
        const res = await fn();
        if (res.status === 'duplicate' || res.status === 'error') {
            error.value = res.message || 'Gagal menyimpan.';
            feedback('wrong');
        } else {
            found.value = { ...found.value, status: res.status, participant: res.participant ?? p.value };
            editing.value = false;
            number.value = '';
            feedback('ok');
            if (okMsg) error.value = null;
        }
    } catch (e) {
        error.value = e.message || 'Tidak ada koneksi ke server.';
        feedback('unknown');
    } finally {
        step.value = 'detail';
    }
}

function save() {
    const n = number.value.trim();
    if (!n) return;
    run(() => dropbagStore(found.value.code, n), true);
}

function giveBack() {
    if (!confirm(`Serahkan drop bag ${p.value?.dropbag_number} ke ${p.value?.name}?`)) return;
    run(() => dropbagReturn(found.value.code), true);
}

function startEdit() {
    editing.value = true;
    number.value = p.value?.dropbag_number ?? '';
    nextTick(() => numberBox.value?.focus());
}

function reset() {
    found.value = null;
    error.value = null;
    editing.value = false;
    number.value = '';
    query.value = '';
    step.value = 'input';
}
</script>

<template>
    <DropbagHistory v-if="history" @back="history = false" />
    <main v-else class="panel" :class="{ 'rp-qr': (step === 'input' || step === 'loading') && inputMode === 'qr' }">
        <!-- 1. Input -->
        <template v-if="step === 'input' || step === 'loading'">
            <div class="seg" role="tablist" aria-label="Cara mencari peserta">
                <button role="tab" :class="{ on: inputMode === 'qr' }" @click="setMode('qr')"><Icon name="camera" :size="18" /> Scan BIB</button>
                <button role="tab" :class="{ on: inputMode === 'search' }" @click="setMode('search')"><Icon name="list" :size="18" /> BIB / nama</button>
                <button aria-label="Daftar drop bag" @click="history = true"><Icon name="clock" :size="18" /> Daftar</button>
            </div>

            <div v-if="!state.online" class="alert warn"><Icon name="wifi-off" :size="20" /><span>Offline — Drop Bag butuh sinyal internet.</span></div>
            <div v-if="error" class="alert bad"><Icon name="alert" :size="20" /><span>{{ error }}</span></div>

            <section v-if="step === 'loading'" class="stage">
                <div class="stage-idle"><Icon name="refresh" :size="30" /><span class="hint">Mencari peserta…</span></div>
            </section>

            <template v-else-if="inputMode === 'qr'">
                <QrReader hint="Arahkan ke QR di BIB / e-ticket peserta" @decode="lookup" />
                <p class="tip"><Icon name="card" :size="18" /><span>QR tidak terbaca? Pakai <b>BIB / nama</b> lalu ketik nomor BIB.</span></p>
            </template>

            <template v-else>
                <div class="input search sticky">
                    <Icon name="list" :size="20" />
                    <input ref="searchBox" v-model="query" type="search" enterkeyhint="search" autocomplete="off" autocapitalize="words"
                           placeholder="Nomor BIB / nama peserta" @keydown.enter.prevent="results.length >= 1 && lookup(results[0].bib)">
                    <button v-if="query" class="eye" aria-label="Hapus pencarian" @click="query = ''"><Icon name="x" :size="20" /></button>
                </div>

                <ul v-if="results.length" class="plist results">
                    <li v-for="r in results" :key="r.bib" role="button" tabindex="0" @click="lookup(r.bib)" @keydown.enter="lookup(r.bib)">
                        <span class="who">
                            <span>{{ r.name }}</span>
                            <small>BIB {{ r.bib }} · {{ categoryName(r.category_id) }} · {{ GENDER[r.gender] ?? '-' }}</small>
                        </span>
                        <span class="st pick">Pilih <Icon name="chevron-right" :size="16" :stroke="3" /></span>
                    </li>
                </ul>
                <p v-else class="empty">
                    {{ query.trim().length < 2 ? 'Ketik nomor BIB atau minimal 2 huruf nama.' : (roster.length ? 'Tidak ada peserta yang cocok.' : 'Data peserta belum diunduh — buka Data Peserta.') }}
                </p>
            </template>
        </template>

        <!-- 2. Detail -->
        <template v-else>
            <article class="pcard">
                <div class="pcard-status" :class="status.cls">
                    <span class="pcard-icon"><Icon :name="status.icon" :size="22" :stroke="2.5" /></span>
                    <div>
                        {{ status.title }}
                        <small v-if="infoText || status.sub">{{ infoText || status.sub }}</small>
                    </div>
                </div>

                <template v-if="p">
                    <div class="pcard-main">
                        <div>
                            <div class="pcard-name">{{ p.name }}</div>
                            <div class="pcard-bib">BIB <b class="num">{{ p.bib ?? '—' }}</b></div>
                        </div>
                        <div v-if="p.dropbag_number && found.status === 'stored'" class="size"><small>DROP BAG</small><b class="num">{{ p.dropbag_number }}</b></div>
                    </div>
                    <div class="pcard-tags">
                        <span v-if="p.category" class="tag"><Icon name="flag" :size="16" /> {{ p.category }}</span>
                        <span v-if="p.gender" class="tag"><Icon name="user" :size="16" /> {{ GENDER[p.gender] }}</span>
                        <span v-if="p.club" class="tag"><Icon name="users" :size="16" /> {{ p.club }}</span>
                    </div>
                    <div v-if="found.status === 'returned' && p.dropbag_number" class="pcard-meta">
                        <span>Nomor drop bag terakhir: <b class="num">{{ p.dropbag_number }}</b></span>
                    </div>

                    <div v-if="showForm" class="input" style="margin-top: 12px">
                        <Icon name="package" :size="20" />
                        <input ref="numberBox" v-model="number" inputmode="numeric" pattern="[0-9]*" autocomplete="off" maxlength="20"
                               @input="number = number.replace(/\D/g, '')"
                               :placeholder="editing ? 'Nomor drop bag baru' : 'Nomor drop bag'" aria-label="Nomor drop bag" @keydown.enter.prevent="save">
                    </div>
                </template>
            </article>

            <div v-if="error" class="alert bad"><Icon name="alert" :size="20" /><span>{{ error }}</span></div>

            <div class="dock">
                <div v-if="p && showForm" class="actions two">
                    <button class="btn lg" :disabled="step === 'saving'" @click="editing ? (editing = false) : reset()">Batal</button>
                    <button class="btn success lg" :disabled="step === 'saving' || !number.trim()" @click="save">
                        <Icon name="package" :size="22" /> {{ step === 'saving' ? 'Menyimpan…' : 'Simpan Drop Bag' }}
                    </button>
                </div>
                <div v-else style="display: grid; gap: 8px">
                    <div v-if="found.status === 'stored'" class="actions two">
                        <button class="btn lg" :disabled="step === 'saving'" @click="startEdit"><Icon name="edit" :size="20" /> Ubah nomor</button>
                        <button class="btn success lg" :disabled="step === 'saving'" @click="giveBack"><Icon name="check" :size="20" /> Serahkan kembali</button>
                    </div>
                    <button class="btn primary lg block" @click="reset">Scan peserta berikutnya <span class="go"><Icon name="chevron-right" :size="20" :stroke="2.75" /></span></button>
                </div>
            </div>
        </template>
    </main>
</template>
