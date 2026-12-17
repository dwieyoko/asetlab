<template>
  <div class="space-y-6 text-on-surface">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div>
        <span class="font-label-sm uppercase tracking-widest text-secondary font-bold">Promotions Engine</span>
        <h1 class="font-headline-lg text-headline-lg text-primary font-extrabold tracking-tight mt-0.5">
          Manajemen Kupon Promo
        </h1>
        <p class="font-body-md text-on-surface-variant">
          Buat kode promo diskon persentase atau nominal tetap untuk kampanye penjualan produk digital Anda.
        </p>
      </div>
      <button
        @click="showCreateModal = true"
        type="button"
        class="self-start lg:self-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest text-xs font-bold shadow-md inline-flex items-center gap-1.5"
      >
        <span class="material-symbols-outlined text-[18px]">add_circle</span>
        <span>Buat Kupon Baru</span>
      </button>
    </div>

    <!-- Coupons Table -->
    <div class="rounded-xl bg-surface-container-low border border-outline-variant/20 overflow-hidden shadow-xl">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-surface-container-lowest/80 text-outline uppercase text-[11px] tracking-wider border-b border-outline-variant/20">
              <th class="py-3.5 px-4">Kode Kupon</th>
              <th class="py-3.5 px-4">Tipe &amp; Nilai</th>
              <th class="py-3.5 px-4">Min. Belanja</th>
              <th class="py-3.5 px-4 text-center">Terpakai</th>
              <th class="py-3.5 px-4">Kedaluwarsa</th>
              <th class="py-3.5 px-4 text-center">Status</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/15 text-xs">
            <tr v-for="c in coupons" :key="c.id" class="hover:bg-surface-container/50">
              <td class="py-3.5 px-4">
                <code class="px-2.5 py-1 rounded-xl bg-primary-container/10 border border-primary-container/30 text-primary-container font-mono font-bold">
                  {{ c.code }}
                </code>
              </td>
              <td class="py-3.5 px-4 font-bold text-primary">
                {{ c.discount_type === 'percent' ? `${Number(c.discount_value)}%` : formatRupiah(c.discount_value) }}
              </td>
              <td class="py-3.5 px-4 text-on-surface-variant">{{ formatRupiah(c.min_purchase) }}</td>
              <td class="py-3.5 px-4 text-center font-mono">
                {{ c.used_count }} / {{ c.max_uses ?? '∞' }}
              </td>
              <td class="py-3.5 px-4 text-outline">{{ c.expires_at || 'Selamanya' }}</td>
              <td class="py-3.5 px-4 text-center">
                <button
                  @click="toggleCoupon(c)"
                  type="button"
                  class="px-2.5 py-1 rounded-xl text-[11px] font-bold border transition-colors"
                  :class="Number(c.is_active) === 1 ? 'bg-secondary/15 text-secondary border-secondary/35' : 'bg-surface-container-highest text-outline border-outline-variant/30'"
                >
                  {{ Number(c.is_active) === 1 ? 'Aktif' : 'Nonaktif' }}
                </button>
              </td>
              <td class="py-3.5 px-4 text-right">
                <button
                  @click="removeCoupon(c)"
                  type="button"
                  class="p-1.5 rounded-xl hover:bg-error-container/30 text-outline hover:text-error transition-colors"
                  title="Hapus kupon"
                >
                  <span class="material-symbols-outlined text-[18px]">delete</span>
                </button>
              </td>
            </tr>
            <tr v-if="!isLoading && coupons.length === 0">
              <td colspan="7" class="py-12 text-center text-outline">Belum ada kupon promo terdaftar.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal Create Coupon -->
    <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
      <div class="relative w-full max-w-md rounded-xl bg-surface-container-high border border-outline-variant/30 p-6 shadow-2xl space-y-4">
        <button @click="showCreateModal = false" type="button" class="absolute top-5 right-5 text-outline hover:text-on-surface">
          <span class="material-symbols-outlined">close</span>
        </button>
        <h3 class="font-headline-sm text-primary font-bold">Buat Kupon Promo Baru</h3>

        <form @submit.prevent="submitCreate" class="space-y-3.5">
          <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Kode Kupon *</label>
            <input v-model="form.code" required type="text" placeholder="PROMO20" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm font-mono uppercase text-on-surface focus:outline-none focus:border-primary-container" />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-on-surface-variant mb-1">Tipe Diskon</label>
              <select v-model="form.discount_type" class="w-full bg-surface-container-low px-3 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface focus:outline-none focus:border-primary-container">
                <option value="percent">Persentase (%)</option>
                <option value="fixed">Nominal (Rp)</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nilai Diskon *</label>
              <input v-model.number="form.discount_value" required min="1" type="number" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface focus:outline-none focus:border-primary-container" />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-on-surface-variant mb-1">Min. Belanja (Rp)</label>
              <input v-model.number="form.min_purchase" min="0" step="10000" type="number" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface focus:outline-none focus:border-primary-container" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-on-surface-variant mb-1">Maks. Pemakaian</label>
              <input v-model="form.max_uses" min="1" type="number" placeholder="Opsional" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface focus:outline-none focus:border-primary-container" />
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Berlaku Hingga (Opsional)</label>
            <input v-model="form.expires_at" type="datetime-local" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface focus:outline-none focus:border-primary-container" />
          </div>

          <div class="pt-2 flex justify-end gap-2">
            <button @click="showCreateModal = false" type="button" class="px-4 py-2 rounded-xl text-xs text-outline hover:text-on-surface">Batal</button>
            <button :disabled="isSaving" type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest text-xs font-bold">
              {{ isSaving ? 'Menyimpan...' : 'Simpan Kupon' }}
            </button>
          </div>
        </form>
      </div>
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
import { ref, onMounted } from 'vue';
import { CouponsApi } from '@/services/api';
import { formatRupiah } from '@/data/mockData';

const coupons = ref([]);
const isLoading = ref(false);
const isSaving = ref(false);
const showCreateModal = ref(false);
const toast = ref({ message: '', type: 'success' });

const form = ref({
  code: '',
  discount_type: 'percent',
  discount_value: 20,
  min_purchase: 0,
  max_uses: '',
  expires_at: '',
});

function showToast(message, type = 'success') {
  toast.value = { message, type };
  setTimeout(() => {
    toast.value = { message: '', type: 'success' };
  }, 3500);
}

async function loadCoupons() {
  isLoading.value = true;
  try {
    const res = await CouponsApi.getAll();
    if (res?.status === 'success' && Array.isArray(res.data)) {
      coupons.value = res.data;
    }
  } catch (err) {
    showToast(err?.message || 'Gagal memuat daftar kupon.', 'error');
  } finally {
    isLoading.value = false;
  }
}

async function submitCreate() {
  isSaving.value = true;
  try {
    const payload = {
      ...form.value,
      code: form.value.code.trim().toUpperCase(),
      expires_at: form.value.expires_at ? form.value.expires_at.replace('T', ' ') + ':00' : null,
    };
    const res = await CouponsApi.create(payload);
    showCreateModal.value = false;
    form.value = { code: '', discount_type: 'percent', discount_value: 20, min_purchase: 0, max_uses: '', expires_at: '' };
    showToast(res?.message || 'Kupon berhasil dibuat.');
    await loadCoupons();
  } catch (err) {
    showToast(err?.message || 'Gagal membuat kupon.', 'error');
  } finally {
    isSaving.value = false;
  }
}

async function toggleCoupon(c) {
  try {
    const next = Number(c.is_active) !== 1;
    const res = await CouponsApi.toggle(c.id, next);
    showToast(res?.message || 'Status kupon diperbarui.');
    await loadCoupons();
  } catch (err) {
    showToast(err?.message || 'Gagal mengubah status kupon.', 'error');
  }
}

async function removeCoupon(c) {
  try {
    const res = await CouponsApi.delete(c.id);
    showToast(res?.message || 'Kupon dihapus.');
    coupons.value = coupons.value.filter((item) => item.id !== c.id);
  } catch (err) {
    showToast(err?.message || 'Gagal menghapus kupon.', 'error');
  }
}

onMounted(loadCoupons);
</script>
