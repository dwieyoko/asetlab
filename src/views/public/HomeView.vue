<template>
  <div>
    <div class="flex flex-col w-full overflow-hidden">
      <!-- Ambient Atmospheric Blooms -->
      <div class="relative w-full">
        <div class="absolute top-10 right-1/4 w-[500px] h-[500px] bg-primary-container/10 rounded-full blur-[140px] pointer-events-none -z-10"></div>
        <div class="absolute top-48 left-10 w-[350px] h-[350px] bg-secondary/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>

        <!-- HERO SECTION -->
        <section class="relative w-full px-margin-mobile md:px-margin pt-space-lg md:pt-space-xl pb-space-xl">
          <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center">
            <!-- Left Content Column -->
            <div class="lg:col-span-7 flex flex-col items-start z-10">
              <div class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-xl bg-surface-container-high/70 border border-outline-variant/25 shadow-sm mb-space-md">
                <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary">Digital Asset Store &amp; Engineering Studio</span>
              </div>

              <h1 class="font-display-hero-mobile md:font-display-hero text-display-hero-mobile md:text-display-hero text-tertiary tracking-tight font-extrabold max-w-2xl leading-[1.15]">
                Aset Digital
                <span class="bg-gradient-to-r from-primary-container via-surface-tint to-secondary bg-clip-text text-transparent">
                  Siap Produksi
                </span>
                untuk Akselerasi
                <span class="bg-gradient-to-r from-surface-tint to-secondary bg-clip-text text-transparent">
                  Produk Anda
                </span>
              </h1>

              <p class="font-body-lg text-body-lg text-on-surface mt-space-md max-w-xl leading-relaxed">
                Temukan UI Kit Figma, Source Code aplikasi web modern, Template Notion OS, dan paket grafis berlisensi komersial. Checkout instan tanpa wajib daftar akun, bayar via QRIS/Virtual Account, dan langsung unduh dari penyimpanan privat.
              </p>

              <!-- Action Buttons -->
              <div class="flex flex-wrap items-center gap-space-md mt-space-xl">
                <router-link
                  class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-gradient-to-r from-primary-container via-surface-tint to-secondary text-on-primary font-label-lg text-label-lg font-bold shadow-[0_4px_25px_rgba(0,242,254,0.38)] hover:shadow-[0_6px_32px_rgba(0,242,254,0.55)] hover:scale-[1.02] active:scale-[0.98] transition-all duration-300"
                  to="/produk"
                >
                  Jelajahi Produk Digital
                  <span class="material-symbols-outlined text-[18px] ml-1.5">arrow_forward</span>
                </router-link>
                <router-link
                  class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl bg-surface-container-high/70 hover:bg-surface-container-highest text-tertiary font-label-lg text-label-lg font-semibold border border-outline-variant/30 transition-all duration-200"
                  to="/portofolio"
                >
                  Lihat Portofolio
                </router-link>
              </div>

              <!-- Trust Highlights -->
              <div class="flex flex-wrap items-center gap-x-6 gap-y-3 mt-space-xl pt-space-md border-t border-outline-variant/20 text-xs text-on-surface-variant">
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-[18px] text-secondary">bolt</span>
                  <span>Unduh Instan Setelah Lunas</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-[18px] text-primary-container">key</span>
                  <span>License Key Unik Otomatis</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-[18px] text-secondary">person_off</span>
                  <span>Mendukung Guest Checkout</span>
                </div>
              </div>
            </div>

            <!-- Right Interactive System Overview Card -->
            <div class="lg:col-span-5 relative mt-space-lg lg:mt-0 flex items-center justify-center">
              <div class="w-full max-w-lg rounded-xl bg-surface-container-low/90 backdrop-blur-xl border border-outline-variant/30 p-6 sm:p-8 shadow-2xl space-y-5 relative overflow-hidden">
                <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full bg-primary-container/15 blur-3xl pointer-events-none"></div>

                <div class="flex items-center justify-between border-b border-outline-variant/20 pb-4">
                  <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-xl bg-primary-container/15 border border-primary-container/30 flex items-center justify-center text-primary-container">
                      <span class="material-symbols-outlined text-[22px]">inventory_2</span>
                    </div>
                    <div>
                      <p class="font-label-lg text-primary font-bold">AsetLab Fulfillment Pipeline</p>
                      <p class="text-[11px] text-outline">Otomatis dari Checkout ke Unduhan</p>
                    </div>
                  </div>
                  <span class="px-2.5 py-1 rounded-xl bg-secondary/15 text-secondary text-[11px] font-bold border border-secondary/30">
                    Aktif
                  </span>
                </div>

                <div class="space-y-3">
                  <div class="p-3.5 rounded-xl bg-surface-container-lowest/85 border border-outline-variant/20 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                      <span class="w-8 h-8 rounded-xl bg-primary-container/15 text-primary-container flex items-center justify-center font-mono text-xs font-bold">01</span>
                      <div>
                        <p class="text-xs font-bold text-primary">Pilih Produk &amp; Guest Checkout</p>
                        <p class="text-[11px] text-outline">Tanpa wajib registrasi terlebih dahulu</p>
                      </div>
                    </div>
                    <span class="material-symbols-outlined text-primary-container text-[18px]">shopping_bag</span>
                  </div>

                  <div class="p-3.5 rounded-xl bg-surface-container-lowest/85 border border-outline-variant/20 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                      <span class="w-8 h-8 rounded-xl bg-secondary/15 text-secondary flex items-center justify-center font-mono text-xs font-bold">02</span>
                      <div>
                        <p class="text-xs font-bold text-primary">Verifikasi Gateway Otomatis</p>
                        <p class="text-[11px] text-outline">QRIS, Virtual Account &amp; E-Wallet</p>
                      </div>
                    </div>
                    <span class="material-symbols-outlined text-secondary text-[18px]">qr_code_2</span>
                  </div>

                  <div class="p-3.5 rounded-xl bg-surface-container-lowest/85 border border-outline-variant/20 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                      <span class="w-8 h-8 rounded-xl bg-primary-container/15 text-primary-container flex items-center justify-center font-mono text-xs font-bold">03</span>
                      <div>
                        <p class="text-xs font-bold text-primary">License Key &amp; File Privat Siap</p>
                        <p class="text-[11px] text-outline">Tersedia di Invoice, Email &amp; Library /akun</p>
                      </div>
                    </div>
                    <span class="material-symbols-outlined text-secondary text-[18px]">download_done</span>
                  </div>
                </div>

                <div class="pt-2 flex items-center justify-between text-xs text-on-surface-variant">
                  <span>Produk Siap Unduh Saat Ini</span>
                  <span class="font-bold text-primary">{{ readyProductsCount }} Produk Live</span>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>

      <!-- SECTION 2: KATEGORI PRODUK DIGITAL -->
      <section class="w-full px-margin-mobile md:px-margin py-space-lg">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
          <router-link
            v-for="cat in categoryCards"
            :key="cat.name"
            :to="{ path: '/produk', query: { kategori: cat.name } }"
            class="group rounded-xl bg-surface-container-low/80 hover:bg-surface-container-high/90 border border-outline-variant/25 hover:border-primary-container/40 p-space-lg transition-all duration-300 flex flex-col justify-between gap-4"
          >
            <div class="flex items-center justify-between">
              <div class="w-11 h-11 rounded-xl bg-surface-container-highest flex items-center justify-center text-primary-container group-hover:bg-primary-container group-hover:text-on-primary transition-colors">
                <span class="material-symbols-outlined text-[22px]">{{ cat.icon }}</span>
              </div>
              <span class="text-xs font-mono text-outline">
                {{ countByCategory(cat.name) }} item
              </span>
            </div>
            <div>
              <h2 class="font-headline-sm text-tertiary font-bold group-hover:text-primary-container transition-colors">
                {{ cat.name }}
              </h2>
              <p class="font-body-sm text-on-surface-variant mt-1 leading-relaxed">
                {{ cat.desc }}
              </p>
            </div>
          </router-link>
        </div>
      </section>

      <!-- SECTION 3: PRODUK DIGITAL TERSEDIA (LIVE DARI DATABASE) -->
      <section class="w-full px-margin-mobile md:px-margin py-space-xl" id="produk-unggulan">
        <div class="max-w-7xl mx-auto space-y-space-lg">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
              <span class="font-label-sm text-label-sm uppercase tracking-widest text-primary-container font-bold">Katalog Resmi</span>
              <h2 class="font-headline-lg text-headline-lg text-tertiary font-bold tracking-tight mt-1">
                Produk Digital Tersedia
              </h2>
            </div>
            <router-link
              to="/produk"
              class="inline-flex items-center gap-1.5 text-sm font-bold text-primary-container hover:underline"
            >
              <span>Lihat Semua Katalog</span>
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </router-link>
          </div>

          <!-- Loading State -->
          <div v-if="!productsLoaded" class="py-12 text-center rounded-xl bg-surface-container-low/60 border border-outline-variant/20">
            <span class="material-symbols-outlined text-3xl text-primary-container animate-spin">progress_activity</span>
            <p class="text-sm text-on-surface-variant mt-2">Memuat katalog produk dari server...</p>
          </div>

          <!-- Live Products Grid -->
          <div v-else-if="featuredProducts.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
            <article
              v-for="item in featuredProducts"
              :key="item.id"
              class="group flex flex-col rounded-xl bg-surface-container-low/85 border border-outline-variant/25 hover:border-primary-container/40 p-space-md shadow-xl transition-all duration-300"
            >
              <router-link :to="`/produk/${item.slug || item.id}`" class="relative block w-full h-48 rounded-xl overflow-hidden bg-surface-container-highest">
                <img
                  v-if="item.image"
                  :src="item.image"
                  :alt="item.title"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                />
                <div v-else class="w-full h-full flex items-center justify-center text-outline">
                  <span class="material-symbols-outlined text-4xl">inventory_2</span>
                </div>
                <div class="absolute top-3 left-3 flex items-center gap-1.5">
                  <span class="px-2.5 py-0.5 rounded-xl bg-surface-container-lowest/90 text-primary text-[11px] font-mono border border-outline-variant/30">
                    {{ item.version || 'v1.0.0' }}
                  </span>
                  <span
                    v-if="item.has_file"
                    class="px-2.5 py-0.5 rounded-xl bg-secondary/20 text-secondary text-[11px] font-bold border border-secondary/35"
                  >
                    Siap Unduh
                  </span>
                </div>
              </router-link>

              <div class="flex flex-col flex-1 pt-space-md space-y-2">
                <div class="flex items-center justify-between text-xs">
                  <span class="font-bold uppercase tracking-wider text-primary-container">{{ item.category }}</span>
                  <span v-if="item.downloads > 0" class="text-on-surface-variant">{{ item.downloads }} terjual</span>
                </div>

                <router-link
                  :to="`/produk/${item.slug || item.id}`"
                  class="font-headline-sm text-primary font-bold line-clamp-1 group-hover:text-primary-container transition-colors"
                >
                  {{ item.title }}
                </router-link>

                <p class="font-body-sm text-on-surface-variant line-clamp-2">
                  {{ item.description || 'Aset digital siap pakai dengan lisensi resmi dan dokumentasi lengkap.' }}
                </p>

                <div class="pt-3 mt-auto border-t border-outline-variant/20 flex items-center justify-between gap-3">
                  <div>
                    <span
                      v-if="item.original_price && item.original_price > item.price"
                      class="block text-xs text-outline line-through"
                    >
                      {{ formatRupiah(item.original_price) }}
                    </span>
                    <span v-if="item.price <= 0" class="font-headline-sm text-secondary font-extrabold">GRATIS</span>
                    <span v-else class="font-headline-sm text-primary font-extrabold">{{ formatRupiah(item.price) }}</span>
                  </div>
                  <router-link
                    :to="`/produk/${item.slug || item.id}`"
                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest text-xs font-bold hover:brightness-110 transition-all"
                  >
                    Detail Produk
                  </router-link>
                </div>
              </div>
            </article>
          </div>

          <!-- Empty State when no real products are published yet -->
          <div v-else class="rounded-xl bg-surface-container-low/80 border border-outline-variant/25 p-10 text-center space-y-3">
            <span class="material-symbols-outlined text-4xl text-outline">inventory_2</span>
            <h3 class="font-headline-sm text-primary font-bold">Katalog Produk Sedang Disiapkan</h3>
            <p class="text-sm text-on-surface-variant max-w-lg mx-auto">
              Saat ini belum ada produk digital yang dipublikasikan. Hanya produk yang telah terverifikasi dan memiliki file unduhan asli yang ditampilkan di halaman ini.
            </p>
            <div class="pt-2 flex flex-wrap justify-center gap-3">
              <router-link
                to="/portofolio"
                class="px-5 py-2.5 rounded-xl bg-surface-container-high hover:bg-surface-bright text-primary text-xs font-bold border border-outline-variant/30"
              >
                Lihat Portofolio
              </router-link>
              <button
                type="button"
                @click="openConsultModal"
                class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest text-xs font-bold"
              >
                Ajukan Kebutuhan Kustom
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- SECTION 4: CALL TO ACTION BANNER -->
      <section class="w-full px-margin-mobile md:px-margin pt-space-md pb-space-xl" id="konsultasi">
        <div class="max-w-7xl mx-auto rounded-xl bg-gradient-to-r from-surface-container-high via-surface-container to-surface-container-high p-space-xl text-center relative overflow-hidden shadow-2xl border border-outline-variant/25">
          <div class="absolute inset-0 bg-gradient-to-r from-primary-container/10 via-transparent to-secondary/10 pointer-events-none"></div>
          <div class="relative z-10 max-w-2xl mx-auto flex flex-col items-center">
            <div class="w-12 h-12 rounded-full bg-primary-container/20 flex items-center justify-center text-primary-container mb-space-md">
              <span class="material-symbols-outlined text-[24px]">rocket_launch</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-tertiary font-extrabold tracking-tight">
              Butuh Aset Khusus atau Ingin Diskusi Proyek?
            </h2>
            <p class="font-body-lg text-body-lg text-on-surface mt-space-sm">
              Jelajahi katalog aset digital siap pakai kami atau kirimkan kebutuhan proyek Anda agar tim kami dapat menyiapkan solusi yang paling tepat.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-space-md mt-space-lg">
              <router-link
                class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-gradient-to-r from-primary-container to-secondary text-on-primary font-label-lg text-label-lg font-bold shadow-[0_4px_25px_rgba(0,242,254,0.4)] hover:brightness-110 transition-all"
                to="/produk"
              >
                Lihat Katalog Produk
                <span class="material-symbols-outlined text-[18px] ml-2">shopping_bag</span>
              </router-link>
              <button
                type="button"
                @click="openConsultModal"
                class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-surface-container-highest text-primary font-label-lg text-label-lg font-medium hover:bg-surface-bright transition-all"
              >
                Hubungi Tim AsetLab
              </button>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- Interactive Consultation Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-md">
      <div class="relative w-full max-w-lg rounded-xl bg-surface-container-high border border-outline-variant/40 p-6 md:p-8 shadow-2xl">
        <button @click="showModal = false" type="button" class="absolute top-5 right-5 text-outline hover:text-on-surface">
          <span class="material-symbols-outlined">close</span>
        </button>
        <div class="flex items-center gap-3 mb-4">
          <div class="w-10 h-10 rounded-full bg-primary-container/20 flex items-center justify-center text-primary-container">
            <span class="material-symbols-outlined text-[20px]">chat</span>
          </div>
          <div>
            <h3 class="font-headline-sm text-headline-sm text-tertiary font-bold">Diskusi Kebutuhan Digital</h3>
            <p class="text-xs text-outline">Kirim ringkasan kebutuhan aset atau pertanyaan lisensi Anda.</p>
          </div>
        </div>

        <form @submit.prevent="submitConsultation" class="space-y-4">
          <div
            v-if="consultFeedback.message"
            class="p-3 rounded-xl text-xs font-semibold border"
            :class="consultFeedback.type === 'error' ? 'bg-error-container/30 border-error/40 text-error' : 'bg-secondary/15 border-secondary/35 text-secondary'"
          >
            {{ consultFeedback.message }}
          </div>
          <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Lengkap *</label>
            <input v-model="form.name" required type="text" placeholder="Nama lengkap Anda" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all" />
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold text-on-surface-variant mb-1">Email *</label>
              <input v-model="form.email" required type="email" placeholder="nama@perusahaan.com" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nomor WhatsApp</label>
              <input v-model="form.whatsapp" type="tel" placeholder="081234567890" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all" />
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Topik</label>
            <select v-model="form.service" class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all">
              <option value="Lisensi & Pembelian Produk Digital">Lisensi &amp; Pembelian Produk Digital</option>
              <option value="Custom UI Kit / Design System">Custom UI Kit / Design System</option>
              <option value="Pengembangan Web / SaaS">Pengembangan Web / SaaS</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Pesan / Kebutuhan</label>
            <textarea v-model="form.notes" rows="3" placeholder="Jelaskan kebutuhan Anda secara singkat..." class="w-full bg-surface-container-low px-3.5 py-2.5 rounded-xl border border-outline-variant/40 text-sm text-on-surface placeholder:text-outline/60 focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all"></textarea>
          </div>

          <div class="pt-2 flex justify-end gap-2.5">
            <button @click="showModal = false" type="button" class="px-4 py-2.5 rounded-xl text-sm text-on-surface-variant hover:bg-surface-container transition-all">Batal</button>
            <button :disabled="isSubmittingConsult" type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest font-bold text-sm hover:brightness-110 shadow-md shadow-primary-container/20 active:scale-[0.99] transition-all disabled:opacity-60">
              {{ isSubmittingConsult ? 'Mengirim...' : 'Kirim Pesan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { products, productsLoaded, formatRupiah } from '@/data/mockData';
import { ConsultationsApi } from '@/services/api';

const categoryCards = [
  {
    name: 'UI Kit',
    icon: 'palette',
    desc: 'Design system Figma, komponen responsif, dan token warna siap handoff.',
  },
  {
    name: 'Source Code',
    icon: 'code_blocks',
    desc: 'Starter web app & landing page modern dengan kode bersih dan terdokumentasi.',
  },
  {
    name: 'Template & OS',
    icon: 'dashboard_customize',
    desc: 'Template operasional Notion, spreadsheet bisnis, dan alur kerja produktivitas.',
  },
  {
    name: '3D & Grafis',
    icon: 'deployed_code',
    desc: 'Ikon 3D resolusi tinggi, ilustrasi vektor, dan aset visual siap pakai.',
  },
];

const liveProducts = computed(() =>
  products.value.filter((p) => p.status === 'Live')
);

const readyProductsCount = computed(() =>
  liveProducts.value.filter((p) => p.has_file).length
);

const featuredProducts = computed(() =>
  liveProducts.value.slice(0, 6)
);

function countByCategory(categoryName) {
  return liveProducts.value.filter((p) => p.category === categoryName).length;
}

const showModal = ref(false);
const isSubmittingConsult = ref(false);
const consultFeedback = ref({ message: '', type: 'success' });

const form = ref({
  name: '',
  email: '',
  whatsapp: '',
  service: 'Lisensi & Pembelian Produk Digital',
  notes: '',
});

function openConsultModal() {
  consultFeedback.value = { message: '', type: 'success' };
  showModal.value = true;
}

async function submitConsultation() {
  consultFeedback.value = { message: '', type: 'success' };
  isSubmittingConsult.value = true;
  try {
    const res = await ConsultationsApi.submit(form.value);
    consultFeedback.value = {
      message: res?.message || `Terima kasih ${form.value.name}! Tim kami akan menghubungi ${form.value.email} dalam 1x24 jam.`,
      type: 'success',
    };
    form.value = {
      name: '',
      email: '',
      whatsapp: '',
      service: 'Lisensi & Pembelian Produk Digital',
      notes: '',
    };
    setTimeout(() => {
      showModal.value = false;
    }, 1800);
  } catch (err) {
    consultFeedback.value = {
      message: err?.message || 'Gagal mengirim pengajuan. Silakan coba kembali.',
      type: 'error',
    };
  } finally {
    isSubmittingConsult.value = false;
  }
}
</script>
