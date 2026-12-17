<template>
  <div class="w-full relative pb-20">
    <div class="pointer-events-none absolute top-10 left-1/4 w-[480px] h-[280px] bg-primary-container/10 rounded-full blur-[140px] -z-10"></div>

    <div class="max-w-4xl mx-auto px-margin-mobile md:px-margin pt-10 space-y-8">
      <div class="space-y-2">
        <span class="text-xs font-bold uppercase tracking-widest text-secondary">Lacak Pesanan Guest</span>
        <h1 class="font-headline-lg text-primary font-extrabold">Cari Invoice &amp; Kirim Ulang Akses Unduhan</h1>
        <p class="text-sm text-on-surface-variant">
          Kehilangan halaman invoice atau ingin melanjutkan pembayaran? Masukkan email saat checkout untuk menerima tautan akses invoice privat ke kotak masuk Anda.
        </p>
      </div>

      <!-- Recent Invoices Stored in This Browser -->
      <div v-if="recentInvoices.length > 0" class="rounded-xl bg-surface-container-low border border-outline-variant/25 p-6 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="font-headline-sm text-primary font-bold flex items-center gap-2">
            <span class="material-symbols-outlined text-primary-container text-[20px]">history</span>
            <span>Pesanan Terakhir di Perangkat Ini</span>
          </h2>
          <span class="text-xs text-outline">{{ recentInvoices.length }} invoice tersimpan</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <router-link
            v-for="inv in recentInvoices"
            :key="inv.invoice_number"
            :to="{ name: 'Invoice', params: { invoice: inv.invoice_number }, query: inv.access_token ? { token: inv.access_token } : {} }"
            class="p-4 rounded-xl bg-surface-container-lowest/80 hover:bg-surface-container border border-outline-variant/25 hover:border-primary-container/40 transition-all flex items-center justify-between gap-3"
          >
            <div class="min-w-0">
              <p class="font-mono text-xs font-bold text-primary truncate">{{ inv.invoice_number }}</p>
              <p class="text-[11px] text-outline mt-0.5">{{ formatRupiah(inv.total_amount) }}</p>
            </div>
            <span class="text-xs font-bold text-secondary shrink-0">Buka →</span>
          </router-link>
        </div>
      </div>

      <!-- Email + Optional Invoice Resend Form -->
      <div class="rounded-xl bg-surface-container-low border border-outline-variant/30 p-6 sm:p-8 space-y-5 shadow-xl">
        <div>
          <h2 class="font-headline-sm text-primary font-bold">Kirim Ulang Tautan Invoice ke Email</h2>
          <p class="text-xs text-on-surface-variant mt-1">
            Isi nomor invoice untuk mengecek status spesifik, atau kosongkan nomor invoice untuk mengirim semua daftar transaksi email Anda.
          </p>
        </div>

        <div
          v-if="feedback.message"
          class="p-4 rounded-xl text-xs font-semibold border flex items-start gap-2.5"
          :class="feedback.type === 'error' ? 'bg-error-container/30 border-error/40 text-error' : 'bg-secondary/15 border-secondary/35 text-secondary'"
        >
          <span class="material-symbols-outlined text-[18px] shrink-0">{{ feedback.type === 'error' ? 'error' : 'check_circle' }}</span>
          <div class="space-y-1">
            <p>{{ feedback.message }}</p>
            <p v-if="foundOrder" class="font-mono text-[11px] text-on-surface">
              Invoice: {{ foundOrder.invoice_number }} • Status: {{ statusLabel(foundOrder.status) }} • Total: {{ formatRupiah(foundOrder.total_amount) }}
            </p>
          </div>
        </div>

        <form @submit.prevent="submitLookup" class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-on-surface-variant mb-1.5">Email Saat Checkout *</label>
              <input
                v-model="form.email"
                type="email"
                required
                placeholder="email@domain.com"
                class="w-full bg-surface-container-lowest px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all"
              />
            </div>

            <div>
              <label class="block text-xs font-semibold text-on-surface-variant mb-1.5">Nomor Invoice (Opsional)</label>
              <input
                v-model="form.invoice_number"
                type="text"
                placeholder="INV-20261217-DIGI-XXXX"
                class="w-full bg-surface-container-lowest px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm font-mono uppercase text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all"
              />
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <p class="text-[11px] text-outline">
              Atau <router-link to="/register" class="text-primary-container hover:underline font-semibold">buat akun dengan email yang sama</router-link> untuk mengklaim otomatis ke Library.
            </p>
            <button
              type="submit"
              :disabled="isSubmitting"
              class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest font-bold text-sm hover:brightness-110 transition-all disabled:opacity-60 inline-flex items-center gap-2"
            >
              <span class="material-symbols-outlined text-[18px]">{{ isSubmitting ? 'progress_activity' : 'mail' }}</span>
              <span>{{ isSubmitting ? 'Memproses...' : 'Kirim Link Invoice' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { CheckoutApi } from '@/services/api';
import { getRecentInvoices } from '@/stores/cart';
import { formatRupiah } from '@/data/mockData';

const recentInvoices = ref(getRecentInvoices());
const form = ref({
  email: '',
  invoice_number: '',
});
const isSubmitting = ref(false);
const foundOrder = ref(null);
const feedback = ref({ message: '', type: 'success' });

function statusLabel(st) {
  if (st === 'paid') return 'Lunas';
  if (st === 'pending') return 'Menunggu Pembayaran';
  if (st === 'expired') return 'Kedaluwarsa';
  return st;
}

async function submitLookup() {
  feedback.value = { message: '', type: 'success' };
  foundOrder.value = null;
  isSubmitting.value = true;
  try {
    const res = await CheckoutApi.trackOrder({
      email: form.value.email.trim(),
      invoice_number: form.value.invoice_number.trim(),
    });
    feedback.value = {
      message: res?.message || 'Permintaan diproses. Silakan cek kotak masuk email Anda.',
      type: 'success',
    };
    if (res?.data?.order) {
      foundOrder.value = res.data.order;
    }
  } catch (err) {
    feedback.value = {
      message: err?.message || 'Gagal mencari pesanan. Periksa kembali input Anda.',
      type: 'error',
    };
  } finally {
    isSubmitting.value = false;
  }
}
</script>
