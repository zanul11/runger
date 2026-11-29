<script setup>
import { computed, ref } from 'vue';
import { dropbagHistory } from '../store.js';
import { formatDayTime } from '../clock.js';
import { usePoll } from '../admin.js';
import Icon from './Icon.vue';

/** Daftar drop bag: nomor, peserta, jam titip & petugas, status diambil kembali. */
const emit = defineEmits(['back']);
const { data, error, loading, load } = usePoll(dropbagHistory, 30_000);

const q = ref('');
const filter = ref('all');   // all | stored | returned
const fold = (s) => String(s ?? '').toLowerCase();
const items = computed(() => (data.value?.items ?? []).filter((r) => (filter.value === 'all'
    || (filter.value === 'stored' ? !r.dropbag_returned_at_ms : !!r.dropbag_returned_at_ms))
    && (!q.value.trim() || [r.name, r.bib, r.dropbag_number, r.dropbag_by].some((v) => fold(v).includes(fold(q.value.trim()))))));
</script>

<template>
    <main class="panel admin">
        <div class="viewbar">
            <button class="btn sm icon-only" aria-label="Kembali" @click="emit('back')"><Icon name="chevron-left" :size="22" :stroke="2.75" /></button>
            <h2>Daftar Drop Bag</h2>
            <button class="btn sm icon-only ghost" :disabled="loading" aria-label="Muat ulang" @click="load"><Icon name="refresh" :size="20" /></button>
        </div>
        <div v-if="error" class="alert warn"><Icon name="wifi-off" :size="20" /><span>{{ error }}</span></div>

        <template v-if="data">
            <div class="stats three">
                <div class="stat dark"><small>Dititipkan</small><b class="num">{{ data.stored }}</b></div>
                <div class="stat"><small>Diambil kembali</small><b class="num">{{ data.returned }}</b></div>
                <div class="stat"><small>Total</small><b class="num">{{ data.items.length }}</b></div>
            </div>

            <div class="input search">
                <Icon name="search" :size="20" />
                <input v-model="q" type="search" autocomplete="off" placeholder="Nama / BIB / nomor drop bag" aria-label="Cari drop bag">
                <button v-if="q" class="eye" aria-label="Hapus pencarian" @click="q = ''"><Icon name="x" :size="20" /></button>
            </div>
            <div class="chips">
                <button :class="{ on: filter === 'all' }" @click="filter = 'all'">Semua</button>
                <button :class="{ on: filter === 'stored' }" @click="filter = 'stored'">Masih dititip <b class="num">{{ data.stored }}</b></button>
                <button :class="{ on: filter === 'returned' }" @click="filter = 'returned'">Sudah diambil <b class="num">{{ data.returned }}</b></button>
            </div>

            <ul v-if="items.length" class="alist">
                <li v-for="r in items" :key="r.registration_number" :style="r.dropbag_returned_at_ms ? 'opacity:.6' : null">
                    <b class="bib num">{{ r.dropbag_number }}</b>
                    <div class="grow">
                        <b>{{ r.name }}</b>
                        <small>BIB {{ r.bib ?? '—' }} · {{ r.category }} · petugas {{ r.dropbag_by ?? '—' }}</small>
                        <small v-if="r.dropbag_returned_at_ms"><Icon name="check" :size="14" /> Diambil {{ formatDayTime(r.dropbag_returned_at_ms) }} oleh {{ r.dropbag_returned_by ?? '—' }}</small>
                    </div>
                    <span class="when"><b class="num">{{ formatDayTime(r.dropbag_at_ms) }}</b><small>WITA</small></span>
                </li>
            </ul>
            <p v-else class="empty">{{ data.items.length ? 'Tidak ada yang cocok.' : 'Belum ada drop bag yang dititipkan.' }}</p>
        </template>
    </main>
</template>
