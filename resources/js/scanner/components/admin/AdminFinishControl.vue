<script setup>
import { computed, ref, watch } from 'vue';
import { adminApi } from '../../store.js';
import { formatTime } from '../../clock.js';
import { fmtDur, usePoll } from '../../admin.js';
import Icon from '../Icon.vue';

/**
 * Kontrol Finish (admin): semua scan di pos FINISH per kategori & gender, urut jam finish,
 * dengan peringkat sementara. "Hapus scan" = abaikan (hasil dihitung ulang), bisa dipulihkan.
 */
const emit = defineEmits(['back', 'track', 'notify']);

const catId = ref(null);
const gender = ref('');        // '' | M | F
const filter = ref('valid');   // valid | ignored
const q = ref('');
const busyId = ref(null);

const query = () => adminApi(`/finish/scans?category=${catId.value ?? ''}&gender=${gender.value}&filter=${filter.value}`);
const { data, error, loading, load } = usePoll(query, 15_000);
watch(data, (d) => {
    if (d && catId.value === null && d.categories.length) {
        catId.value = d.categories[0].id;
        load();
    }
});
watch([catId, gender, filter], () => load());

const fold = (s) => String(s ?? '').toLowerCase();
const rows = computed(() => {
    const term = fold(q.value.trim());
    return (data.value?.scans ?? []).filter((r) => !term || r.bib.includes(term) || fold(r.name).includes(term));
});

async function act(r, action) {
    const msg = action === 'ignore'
        ? `Hapus scan finish BIB ${r.bib} · ${r.name}? Peserta tidak dihitung finish (bisa dipulihkan).`
        : `Pulihkan scan finish BIB ${r.bib} · ${r.name}?`;
    if (!confirm(msg)) return;
    busyId.value = r.id;
    try {
        await adminApi(`/scans/${r.id}/${action}`, { method: 'POST' });
        emit('notify', action === 'ignore' ? `Scan finish ${r.bib} dihapus` : `Scan finish ${r.bib} dipulihkan`);
        await load();
    } catch (e) {
        emit('notify', e.message || 'Gagal');
    } finally {
        busyId.value = null;
    }
}
</script>

<template>
    <main class="panel admin">
        <div class="viewbar">
            <button class="btn sm icon-only" aria-label="Kembali" @click="emit('back')"><Icon name="chevron-left" :size="22" :stroke="2.75" /></button>
            <h2>Kontrol Finish</h2>
            <button class="btn sm icon-only ghost" :disabled="loading" aria-label="Muat ulang" @click="load"><Icon name="refresh" :size="20" /></button>
        </div>
        <div v-if="error" class="alert warn"><Icon name="wifi-off" :size="20" /><span>{{ error }}</span></div>

        <template v-if="data">
            <div class="chips">
                <button v-for="c in data.categories" :key="c.id" :class="{ on: c.id === catId }" @click="catId = c.id">{{ c.name }}</button>
                <span class="sep"></span>
                <button :class="{ on: gender === '' }" @click="gender = ''">Semua</button>
                <button :class="{ on: gender === 'M' }" @click="gender = 'M'">Laki-laki</button>
                <button :class="{ on: gender === 'F' }" @click="gender = 'F'">Perempuan</button>
            </div>
            <div class="chips">
                <button :class="{ on: filter === 'valid' }" @click="filter = 'valid'">Dihitung</button>
                <button :class="{ on: filter === 'ignored' }" @click="filter = 'ignored'">Dihapus</button>
            </div>
            <div class="input search">
                <Icon name="search" :size="20" />
                <input v-model="q" type="search" autocomplete="off" placeholder="Cari BIB / nama" aria-label="Cari">
                <button v-if="q" class="eye" aria-label="Hapus pencarian" @click="q = ''"><Icon name="x" :size="20" /></button>
            </div>

            <div class="section-title"><span>{{ rows.length }} scan finish</span></div>
            <ul v-if="rows.length" class="alist">
                <li v-for="r in rows" :key="r.id">
                    <b class="bib num">{{ r.rank_overall ? `#${r.rank_overall}` : r.bib }}</b>
                    <div class="grow tap" @click="emit('track', r.bib)">
                        <b>{{ r.name }}</b>
                        <small>
                            BIB <span class="num">{{ r.bib }}</span> · {{ r.gender === 'F' ? 'P' : r.gender === 'M' ? 'L' : '-' }}<template v-if="r.rank_gender"> #{{ r.rank_gender }}</template>
                            · finish {{ formatTime(r.scanned_at_ms) }}<template v-if="r.scanner"> · {{ r.scanner }}</template>
                        </small>
                        <small v-if="r.is_ignored" class="hot">{{ r.reason_label }}</small>
                    </div>
                    <span class="when" style="display: grid; gap: 6px; justify-items: end">
                        <b v-if="r.gun_time_ms != null" class="num">{{ fmtDur(r.gun_time_ms) }}</b>
                        <button v-if="!r.is_ignored" class="btn sm danger" :disabled="busyId === r.id" @click="act(r, 'ignore')"><Icon name="trash" :size="16" /> Hapus</button>
                        <button v-else class="btn sm" :disabled="busyId === r.id" @click="act(r, 'restore')"><Icon name="refresh" :size="16" /> Pulihkan</button>
                    </span>
                </li>
            </ul>
            <p v-else class="empty">{{ filter === 'ignored' ? 'Tidak ada scan finish yang dihapus.' : 'Belum ada scan finish.' }}</p>
        </template>
    </main>
</template>
