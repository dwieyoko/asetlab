<template>
  <div class="space-y-6 text-on-surface">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div>
        <span class="font-label-sm uppercase tracking-widest text-primary-fixed-dim font-bold">Digital Store Operations</span>
        <h1 class="font-headline-lg text-headline-lg text-primary font-extrabold tracking-tight mt-0.5">
          Order Digital &amp; Lisensi Pembeli
        </h1>
        <p class="font-body-md text-on-surface-variant">
          Pantau seluruh invoice checkout produk digital, konfirmasi pelunasan manual, dan kelola kuota unduhan License Key pembeli.
        </p>
      </div>
      <button
        @click="loadData"
        :disabled="isLoading"
        type="button"
        class="self-start lg:self-auto px-4 py-2.5 rounded-xl bg-surface-container-high hover:bg-surface-variant text-xs font-semibold text-primary border border-outline-variant/30 inline-flex items-center gap-1.5"
      >
        <span class="material-symbols-outlined text-[16px]" :class="{ 'animate-spin': isLoading }">refresh</span>
        <span>{{ isLoading ? 'Memuat...' : 'Refresh Data' }}</span>
      </button>
    </div>

    <!-- Tabs & Search -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 p-3 rounded-xl bg-surface-container-low border border-outline-variant/20">
      <div class="flex items-center gap-2">
        <button
          @click="activeTab = 'orders'"
          type="button"
          class="px-4 py-2 rounded-xl text-xs font-bold transition-all"
          :class="activeTab === 'orders'
            ? 'bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest shadow'
            : 'bg-surface-container text-on-surface-variant hover:text-on-surface'"
        >
          Order Digital ({{ orders.length }})
        </button>
        <button
          @click="activeTab = 'licenses'"
          type="button"
          class="px-4 py-2 rounded-xl text-xs font-bold transition-all"
          :class="activeTab === 'licenses'
            ? 'bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest shadow'
            : 'bg-surface-container text-on-surface-variant hover:text-on-surface'"
        >
          License Keys ({{ licenses.length }})
        </button>
      </div>

      <div class="relative w-full sm:w-72">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[17px]">search</span>
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Cari invoice, email, license key..."
          class="w-full bg-surface-container pl-9 pr-4 py-2 rounded-xl border border-outline-variant/30 text-xs text-on-surface placeholder:text-outline focus:outline-none focus:border-primary-container"
        />
      </div>
    </div>

    <!-- TAB 1: DIGITAL ORDERS -->
    <div v-if="activeTab === 'orders'" class="rounded-xl bg-surface-container-low border border-outline-variant/20 overflow-hidden shadow-xl">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-surface-container-lowest/80 text-outline uppercase text-[11px] tracking-wider border-b border-outline-variant/20">
              <th class="py-3.5 px-4">Invoice</th>
              <th class="py-3.5 px-4">Pembeli</th>
              <th class="py-3.5 px-4">Produk</th>
              <th class="py-3.5 px-4">Metode</th>
              <th class="py-3.5 px-4 text-right">Total</th>
              <th class="py-3.5 px-4 text-center">Status</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/15 text-xs">
            <tr v-for="ord in filteredOrders" :key="ord.id" class="hover:bg-surface-container/50">
              <td class="py-3.5 px-4 whitespace-nowrap">
                <p class="font-mono font-bold text-primary">{{ ord.invoice_number }}</p>
                <p class="text-[11px] text-outline">{{ ord.created_at }}</p>
              </td>
              <td class="py-3.5 px-4">
                <p class="font-semibold text-on-surface">{{ ord.buyer_name }}</p>
                <p class="text-[11px] text-outline">{{ ord.buyer_email }}</p>
              </td>
              <td class="py-3.5 px-4 max-w-[220px]">
                <p class="line-clamp-1 text-on-surface">{{ ord.item_titles || `${ord.item_count} produk` }}</p>
                <p v-if="ord.coupon_code" class="text-[10px] text-secondary font-mono">Kupon: {{ ord.coupon_code }}</p>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap text-on-surface-variant">{{ ord.payment_method || '-' }}</td>
              <td class="py-3.5 px-4 text-right whitespace-nowrap font-bold text-primary font-tabular">{{ formatRupiah(ord.total_amount) }}</td>
              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <span
                  class="px-2.5 py-1 rounded-xl font-bold text-[11px]"
                  :class="ord.status === 'paid' ? 'bg-secondary/15 text-secondary' : ord.status === 'pending' ? 'bg-amber-500/15 text-amber-300' : 'bg-error-container/30 text-error'"
                >
                  {{ ord.status === 'paid' ? 'Lunas' : ord.status === 'pending' ? 'Menunggu' : ord.status }}
                </span>
              </td>
              <td class="py-3.5 px-4 text-right whitespace-nowrap">
                <div class="flex items-center justify-end gap-1.5">
                  <button
                    v-if="ord.status === 'pending'"
                    @click="confirmPaid(ord)"
                    :disabled="busyId === ord.id"
                    type="button"
                    class="px-2.5 py-1 rounded-xl bg-secondary/15 hover:bg-secondary/30 text-secondary font-bold text-[11px] border border-secondary/35 disabled:opacity-50"
                  >
                    {{ busyId === ord.id ? '...' : 'Set Lunas' }}
                  </button>
                  <router-link
                    :to="{ name: 'Invoice', params: { invoice: ord.invoice_number }, query: { token: ord.access_token } }"
                    target="_blank"
                    class="p-1.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-primary"
                    title="Buka Invoice"
                  >
                    <span class="material-symbols-outlined text-[17px]">open_in_new</span>
                  </router-link>
                </div>
              </td>
            </tr>
            <tr v-if="filteredOrders.length === 0">
              <td colspan="7" class="py-12 text-center text-outline">Belum ada pesanan digital yang sesuai.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- TAB 2: USER LICENSES -->
    <div v-else class="rounded-xl bg-surface-container-low border border-outline-variant/20 overflow-hidden shadow-xl">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-surface-container-lowest/80 text-outline uppercase text-[11px] tracking-wider border-b border-outline-variant/20">
              <th class="py-3.5 px-4">License Key</th>
              <th class="py-3.5 px-4">Produk</th>
              <th class="py-3.5 px-4">Pemilik</th>
              <th class="py-3.5 px-4 text-center">Kuota Unduhan</th>
              <th class="py-3.5 px-4 text-center">Status</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/15 text-xs">
            <tr v-for="lic in filteredLicenses" :key="lic.id" class="hover:bg-surface-container/50">
              <td class="py-3.5 px-4 whitespace-nowrap">
                <code class="font-mono font-bold text-secondary">{{ lic.license_key }}</code>
                <p class="text-[11px] text-outline font-mono">{{ lic.invoice_number }}</p>
              </td>
              <td class="py-3.5 px-4">
                <p class="font-semibold text-primary line-clamp-1">{{ lic.product_title }}</p>
                <p class="text-[11px] text-outline">{{ lic.product_sku }} • {{ lic.version }}</p>
              </td>
              <td class="py-3.5 px-4">
                <p class="text-on-surface font-medium">{{ lic.buyer_name || '-' }}</p>
                <p class="text-[11px] text-outline">{{ lic.buyer_email }}</p>
              </td>
              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <span class="font-mono font-bold" :class="lic.download_count >= lic.max_downloads ? 'text-error' : 'text-on-surface'">
                  {{ lic.download_count }} / {{ lic.max_downloads }}
                </span>
              </td>
              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <span
                  class="px-2.5 py-1 rounded-xl text-[11px] font-bold"
                  :class="lic.is_active ? 'bg-secondary/15 text-secondary' : 'bg-error-container/30 text-error'"
                >
                  {{ lic.is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="py-3.5 px-4 text-right whitespace-nowrap">
                <div class="flex items-center justify-end gap-1.5">
                  <button
                    @click="resetQuota(lic)"
                    :disabled="busyId === `lic-${lic.id}`"
                    type="button"
                    class="px-2.5 py-1 rounded-xl bg-surface-container-high hover:bg-surface-bright text-primary-container text-[11px] font-bold border border-outline-variant/30"
                    title="Reset jumlah unduhan kembali ke 0"
                  >
                    Reset Kuota
                  </button>
                  <button
                    @click="toggleLicense(lic)"
                    :disabled="busyId === `lic-${lic.id}`"
                    type="button"
                    class="px-2.5 py-1 rounded-xl text-[11px] font-bold border transition-colors"
                    :class="lic.is_active ? 'bg-error-container/20 text-error border-error/30 hover:bg-error-container/35' : 'bg-secondary/15 text-secondary border-secondary/35'"
                  >
                    {{ lic.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="filteredLicenses.length === 0">
              <td colspan="6" class="py-12 text-center text-outline">Belum ada lisensi yang diterbitkan.</td>
            </tr>
          </tbody>
        </table>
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
import { ref, computed, onMounted } from 'vue';
import { LicensesApi, PaymentApi } from '@/services/api';
import { formatRupiah } from '@/data/mockData';

const activeTab = ref('orders');
const searchQuery = ref('');
const isLoading = ref(false);
const busyId = ref('');
const orders = ref([]);
const licenses = ref([]);
const toast = ref({ message: '', type: 'success' });

function showToast(message, type = 'success') {
  toast.value = { message, type };
  setTimeout(() => {
    toast.value = { message: '', type: 'success' };
  }, 3500);
}

async function loadData() {
  isLoading.value = true;
  try {
    const res = await LicensesApi.getAll();
    if (res?.status === 'success' && res?.data) {
      orders.value = res.data.orders || [];
      licenses.value = res.data.licenses || [];
    }
  } catch (err) {
    showToast(err?.message || 'Gagal memuat data order & lisensi.', 'error');
  } finally {
    isLoading.value = false;
  }
}

const filteredOrders = computed(() => {
  const q = searchQuery.value.toLowerCase().trim();
  if (!q) return orders.value;
  return orders.value.filter(
    (o) =>
      String(o.invoice_number || '').toLowerCase().includes(q) ||
      String(o.buyer_email || '').toLowerCase().includes(q) ||
      String(o.buyer_name || '').toLowerCase().includes(q) ||
      String(o.item_titles || '').toLowerCase().includes(q)
  );
});

const filteredLicenses = computed(() => {
  const q = searchQuery.value.toLowerCase().trim();
  if (!q) return licenses.value;
  return licenses.value.filter(
    (l) =>
      String(l.license_key || '').toLowerCase().includes(q) ||
      String(l.buyer_email || '').toLowerCase().includes(q) ||
      String(l.product_title || '').toLowerCase().includes(q) ||
      String(l.invoice_number || '').toLowerCase().includes(q)
  );
});

async function confirmPaid(ord) {
  busyId.value = ord.id;
  try {
    const res = await PaymentApi.adminConfirm(ord.invoice_number, 'paid', ord.payment_method || 'Konfirmasi Manual Admin');
    showToast(res?.message || `Invoice ${ord.invoice_number} berhasil dilunaskan.`);
    await loadData();
  } catch (err) {
    showToast(err?.message || 'Gagal mengonfirmasi pembayaran.', 'error');
  } finally {
    busyId.value = '';
  }
}

async function resetQuota(lic) {
  busyId.value = `lic-${lic.id}`;
  try {
    const res = await LicensesApi.resetQuota(lic.id);
    showToast(res?.message || 'Kuota direset ke 0.');
    await loadData();
  } catch (err) {
    showToast(err?.message || 'Gagal mereset kuota.', 'error');
  } finally {
    busyId.value = '';
  }
}

async function toggleLicense(lic) {
  busyId.value = `lic-${lic.id}`;
  try {
    const res = await LicensesApi.toggleActive(lic.id, !lic.is_active);
    showToast(res?.message || 'Status lisensi diperbarui.');
    await loadData();
  } catch (err) {
    showToast(err?.message || 'Gagal mengubah status lisensi.', 'error');
  } finally {
    busyId.value = '';
  }
}

onMounted(loadData);
</script>
