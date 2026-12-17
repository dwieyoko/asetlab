<template>
  <div class="space-y-6 text-on-surface">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div>
        <span class="font-label-sm uppercase tracking-widest text-primary-container font-bold">Customer Inquiries</span>
        <h1 class="font-headline-lg text-headline-lg text-primary font-extrabold tracking-tight mt-0.5">
          Inbox Konsultasi &amp; Pesan
        </h1>
        <p class="font-body-md text-on-surface-variant">
          Kelola pesan masuk dari form konsultasi &amp; pertanyaan pelanggan di halaman beranda.
        </p>
      </div>
      <button
        @click="loadMessages"
        :disabled="isLoading"
        type="button"
        class="self-start lg:self-auto px-4 py-2.5 rounded-xl bg-surface-container-high hover:bg-surface-variant text-xs font-semibold text-primary border border-outline-variant/30 inline-flex items-center gap-1.5"
      >
        <span class="material-symbols-outlined text-[16px]" :class="{ 'animate-spin': isLoading }">refresh</span>
        <span>{{ isLoading ? 'Memuat...' : 'Refresh Inbox' }}</span>
      </button>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2 p-3 rounded-xl bg-surface-container-low border border-outline-variant/20">
      <button
        v-for="tab in tabs"
        :key="tab.value"
        @click="statusFilter = tab.value"
        type="button"
        class="px-4 py-2 rounded-xl text-xs font-bold transition-all"
        :class="statusFilter === tab.value
          ? 'bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest shadow'
          : 'bg-surface-container text-on-surface-variant hover:text-on-surface'"
      >
        {{ tab.label }} ({{ countByStatus(tab.value) }})
      </button>
    </div>

    <!-- Messages List -->
    <div v-if="filteredMessages.length === 0" class="rounded-xl bg-surface-container-low border border-outline-variant/20 p-12 text-center">
      <span class="material-symbols-outlined text-5xl text-outline mb-3">inbox</span>
      <h3 class="font-headline-sm text-primary font-bold">Inbox Kosong</h3>
      <p class="text-sm text-on-surface-variant mt-1">Belum ada pesan konsultasi untuk filter ini.</p>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <article
        v-for="msg in filteredMessages"
        :key="msg.id"
        class="rounded-xl bg-surface-container-low border border-outline-variant/25 p-5 flex flex-col justify-between gap-4 shadow-lg"
      >
        <div class="space-y-3">
          <div class="flex items-start justify-between gap-3">
            <div>
              <h3 class="font-headline-sm text-primary font-bold">{{ msg.name }}</h3>
              <p class="text-xs text-outline">{{ msg.email }} • {{ msg.created_at }}</p>
            </div>
            <span
              class="px-2.5 py-1 rounded-xl text-[11px] font-bold shrink-0"
              :class="msg.status === 'new' ? 'bg-primary-container/15 text-primary-container' : msg.status === 'contacted' ? 'bg-amber-500/15 text-amber-300' : 'bg-secondary/15 text-secondary'"
            >
              {{ msg.status === 'new' ? 'Baru' : msg.status === 'contacted' ? 'Dihubungi' : 'Selesai' }}
            </span>
          </div>

          <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-surface-container text-[11px] font-semibold text-secondary">
            <span class="material-symbols-outlined text-[14px]">topic</span>
            <span>{{ msg.service_category }}</span>
          </div>

          <p class="text-xs text-on-surface leading-relaxed bg-surface-container-lowest/70 p-3.5 rounded-xl border border-outline-variant/20 whitespace-pre-line">
            {{ msg.notes || 'Tidak ada catatan tambahan.' }}
          </p>
        </div>

        <div class="pt-3 border-t border-outline-variant/20 flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <a
              v-if="msg.whatsapp"
              :href="formatWaHref(msg.whatsapp)"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-secondary/15 hover:bg-secondary/25 text-secondary text-xs font-bold border border-secondary/35"
            >
              <span class="material-symbols-outlined text-[15px]">chat</span>
              WhatsApp
            </a>
            <a
              :href="`mailto:${msg.email}`"
              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-primary text-xs font-semibold border border-outline-variant/30"
            >
              <span class="material-symbols-outlined text-[15px]">mail</span>
              Email
            </a>
          </div>

          <div class="flex items-center gap-1.5">
            <select
              :value="msg.status"
              @change="changeStatus(msg, $event.target.value)"
              class="bg-surface-container text-xs text-on-surface px-2.5 py-1.5 rounded-xl border border-outline-variant/30 focus:outline-none focus:border-primary-container"
            >
              <option value="new">Baru</option>
              <option value="contacted">Dihubungi</option>
              <option value="closed">Selesai</option>
            </select>
            <button
              @click="removeMsg(msg)"
              type="button"
              class="p-1.5 rounded-xl hover:bg-error-container/30 text-outline hover:text-error"
              title="Hapus pesan"
            >
              <span class="material-symbols-outlined text-[18px]">delete</span>
            </button>
          </div>
        </div>
      </article>
    </div>

    <!-- Toast -->
    <div
      v-if="toast.message"
      class="fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl bg-surface-container-highest text-xs font-semibold shadow-2xl flex items-center gap-2 border"
      :class="toast.type === 'error' ? 'border-error/40 text-error' : 'border-secondary/40 text-secondary'"
    >
      <span class="material-symbols-outlined text-[18px]">{{ toast.type === 'error' ? 'error' : 'check_circle' }}</span>
      <span>{{ toast.message }}</span>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { ConsultationsApi } from '@/services/api';

const messages = ref([]);
const isLoading = ref(false);
const statusFilter = ref('all');
const toast = ref({ message: '', type: 'success' });

const tabs = [
  { label: 'Semua', value: 'all' },
  { label: 'Baru', value: 'new' },
  { label: 'Dihubungi', value: 'contacted' },
  { label: 'Selesai', value: 'closed' },
];

function showToast(message, type = 'success') {
  toast.value = { message, type };
  setTimeout(() => {
    toast.value = { message: '', type: 'success' };
  }, 3500);
}

function countByStatus(val) {
  if (val === 'all') return messages.value.length;
  return messages.value.filter((m) => m.status === val).length;
}

const filteredMessages = computed(() => {
  if (statusFilter.value === 'all') return messages.value;
  return messages.value.filter((m) => m.status === statusFilter.value);
});

function formatWaHref(raw) {
  let digits = String(raw || '').replace(/[^0-9]/g, '');
  if (digits.startsWith('0')) {
    digits = '62' + digits.slice(1);
  }
  return `https://wa.me/${digits}`;
}

async function loadMessages() {
  isLoading.value = true;
  try {
    const res = await ConsultationsApi.getAll();
    if (res?.status === 'success' && Array.isArray(res.data)) {
      messages.value = res.data;
    }
  } catch (err) {
    showToast(err?.message || 'Gagal memuat inbox konsultasi.', 'error');
  } finally {
    isLoading.value = false;
  }
}

async function changeStatus(msg, nextStatus) {
  try {
    const res = await ConsultationsApi.updateStatus(msg.id, nextStatus);
    msg.status = nextStatus;
    showToast(res?.message || 'Status diperbarui.');
  } catch (err) {
    showToast(err?.message || 'Gagal memperbarui status.', 'error');
  }
}

async function removeMsg(msg) {
  try {
    const res = await ConsultationsApi.delete(msg.id);
    messages.value = messages.value.filter((m) => m.id !== msg.id);
    showToast(res?.message || 'Pesan dihapus.');
  } catch (err) {
    showToast(err?.message || 'Gagal menghapus pesan.', 'error');
  }
}

onMounted(loadMessages);
</script>
