<template>
  <div>
    <div class="flex flex-col w-full relative">
      <!-- Subtle top ambient light -->
      <div class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 w-[680px] h-[280px] bg-primary-container/[0.06] rounded-full blur-[140px] -z-10"></div>

      <!-- Header & Discovery Area -->
      <section class="w-full px-margin-mobile md:px-margin pt-space-lg pb-space-xl">
        <div class="max-w-7xl mx-auto flex flex-col items-center text-center space-y-space-md">
          <div class="inline-flex items-center gap-space-xs px-3.5 py-1 rounded-xl bg-white/[0.04] border border-white/[0.08] text-secondary font-label-md text-label-md">
            <span class="w-2 h-2 rounded-full bg-secondary"></span>
            <span>Katalog Produk Digital Resmi</span>
            <span class="text-on-surface-variant font-normal">| {{ liveProducts.length }} Produk Live</span>
          </div>

          <h1 class="font-display-hero-mobile md:font-display-hero text-display-hero-mobile md:text-display-hero text-primary tracking-tight max-w-4xl">
            Produk Digital Siap Pakai untuk <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-container to-secondary">Mempercepat Proyek</span> Anda
          </h1>
          <p class="font-body-lg text-body-lg max-w-2xl text-on-surface-variant">
            Komponen UI, source code web modern, template operasional, dan paket grafis siap pakai dengan lisensi resmi serta unduhan instan setelah pembayaran terverifikasi.
          </p>

          <!-- Search Bar -->
          <div class="w-full max-w-3xl pt-space-sm">
            <div class="relative flex items-center bg-[#11131a] rounded-xl p-2 border border-white/[0.1] focus-within:border-white/[0.25] transition-colors shadow-lg">
              <div class="pl-3 pr-2 flex items-center text-on-surface-variant">
                <span class="material-symbols-outlined text-[22px]">search</span>
              </div>
              <input
                v-model="searchQuery"
                class="w-full bg-transparent font-body-md text-body-md text-primary placeholder-outline focus:outline-none py-1.5"
                placeholder="Cari UI Kit, source code, template Notion, atau SKU..."
                type="text"
              />
              <button
                v-if="searchQuery"
                @click="searchQuery = ''"
                type="button"
                aria-label="Hapus pencarian"
                class="mr-2 text-outline hover:text-primary"
              >
                <span class="material-symbols-outlined text-[20px]">close</span>
              </button>
            </div>
          </div>

          <!-- Category Filter Pills -->
          <div class="w-full max-w-5xl pt-space-sm flex flex-wrap items-center justify-center gap-space-xs md:gap-space-sm">
            <button
              v-for="cat in categories"
              :key="cat"
              @click="selectCategory(cat)"
              type="button"
              class="px-4 py-2 rounded-xl font-label-md text-label-md font-semibold transition-all border"
              :class="activeCategory === cat
                ? 'bg-[#fafafa] text-[#09090b] font-bold border-transparent shadow-sm'
                : 'bg-white/[0.04] text-on-surface-variant hover:text-primary hover:bg-white/[0.08] border-white/[0.08]'"
            >
              {{ cat }}
            </button>
          </div>
        </div>
      </section>

      <!-- Filter & Sort Controls Ribbon -->
      <section class="w-full px-margin-mobile md:px-margin pb-space-lg">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-4 bg-[#11131a] rounded-xl p-4 border border-white/[0.08]">
          <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
            <span class="text-xs text-on-surface-variant mr-1">
              Menampilkan <strong class="text-primary">{{ filteredProducts.length }}</strong> produk
            </span>
            <span class="hidden sm:inline text-white/15">|</span>
            <button
              v-for="pf in priceFilters"
              :key="pf.value"
              @click="priceFilter = pf.value"
              type="button"
              class="px-3 py-1 rounded-xl text-xs font-semibold transition-colors border"
              :class="priceFilter === pf.value
                ? 'bg-secondary/15 text-secondary border-secondary/35'
                : 'bg-white/[0.03] text-on-surface-variant hover:text-primary border-white/[0.08]'"
            >
              {{ pf.label }}
            </button>
          </div>

          <div class="flex items-center gap-2">
            <div class="relative inline-flex items-center bg-[#09090b] rounded-xl px-3.5 py-2 border border-white/[0.1]">
              <span class="font-label-sm text-label-sm text-outline mr-2">URUTKAN:</span>
              <select v-model="sortBy" class="bg-transparent font-label-md text-label-md text-primary focus:outline-none cursor-pointer pr-4 appearance-none">
                <option class="bg-[#11131a] text-primary" value="populer">Terpopuler</option>
                <option class="bg-[#11131a] text-primary" value="terbaru">Terbaru</option>
                <option class="bg-[#11131a] text-primary" value="harga-rendah">Harga Terendah</option>
                <option class="bg-[#11131a] text-primary" value="harga-tinggi">Harga Tertinggi</option>
              </select>
              <span class="material-symbols-outlined text-[16px] text-on-surface-variant pointer-events-none ml-1">expand_more</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Product Catalog Grid -->
      <section class="w-full px-margin-mobile md:px-margin pb-space-xl">
        <!-- Skeleton Shimmer Loading -->
        <div v-if="!productsLoaded" class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
          <div v-for="n in 6" :key="n" class="rounded-xl border border-white/[0.06] bg-[#11131a] p-4 space-y-4">
            <div class="w-full aspect-[16/10] rounded-xl skeleton-shimmer"></div>
            <div class="h-4 w-24 rounded-xl skeleton-shimmer"></div>
            <div class="h-5 w-3/4 rounded-xl skeleton-shimmer"></div>
            <div class="h-4 w-full rounded-xl skeleton-shimmer"></div>
            <div class="h-9 w-full rounded-xl skeleton-shimmer"></div>
          </div>
        </div>

        <div v-else class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
          <article
            v-for="item in filteredProducts"
            :key="item.id"
            @mousemove="handleSpotlightMove"
            class="studio-card spotlight-card group flex flex-col rounded-xl p-space-md hover:-translate-y-1"
          >
            <!-- Card Image Cover -->
            <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-surface-container">
              <router-link :to="`/produk/${item.slug || item.id}`" class="block w-full h-full">
                <img
                  v-if="item.image"
                  :src="item.image"
                  :alt="item.title"
                  loading="lazy"
                  class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                />
                <div v-else class="w-full h-full flex items-center justify-center text-outline">
                  <span class="material-symbols-outlined text-5xl">inventory_2</span>
                </div>
              </router-link>

              <!-- Badges -->
              <div class="absolute top-3 left-3 flex items-center gap-1.5 pointer-events-none">
                <span
                  v-if="item.downloads >= 10"
                  class="px-2.5 py-0.5 rounded-xl bg-secondary/20 backdrop-blur-md text-secondary text-[11px] font-bold flex items-center gap-1 border border-secondary/30"
                >
                  <span class="material-symbols-outlined text-[13px]">local_fire_department</span> Terlaris
                </span>
                <span class="px-2.5 py-0.5 rounded-xl bg-[#09090b]/85 text-primary text-[11px] font-mono border border-white/10">
                  {{ item.version || 'v1.0.0' }}
                </span>
              </div>

              <!-- Quick Preview Button -->
              <button
                @click.stop="openQuickView(item)"
                type="button"
                class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-200 inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#09090b]/90 hover:bg-[#161822] text-primary text-xs font-semibold border border-white/15 shadow-lg"
                title="Preview cepat produk"
              >
                <span class="material-symbols-outlined text-[15px]">visibility</span>
                <span>Quick View</span>
              </button>
            </div>

            <!-- Content Area -->
            <div class="flex flex-col flex-1 pt-space-md space-y-space-sm">
              <div class="flex items-center justify-between">
                <span class="text-primary-container font-label-sm text-label-sm font-bold uppercase tracking-wider">{{ item.category }}</span>
                <div class="flex items-center gap-1.5 text-xs">
                  <span
                    class="px-2 py-0.5 rounded-xl font-semibold"
                    :class="item.has_file ? 'bg-secondary/10 text-secondary border border-secondary/25' : 'bg-amber-500/15 text-amber-300'"
                  >
                    {{ item.has_file ? 'Siap Unduh' : 'File Disiapkan' }}
                  </span>
                  <span v-if="item.downloads > 0" class="text-on-surface-variant font-medium">
                    • {{ item.downloads }} terjual
                  </span>
                </div>
              </div>

              <router-link :to="`/produk/${item.slug || item.id}`" class="font-headline-sm text-headline-sm text-primary group-hover:text-white transition-colors line-clamp-1 font-bold">
                {{ item.title }}
              </router-link>

              <p class="font-body-sm text-body-sm line-clamp-2 text-on-surface-variant">
                {{ item.description || 'Aset digital siap pakai dengan lisensi resmi dan dokumentasi lengkap.' }}
              </p>

              <!-- Price & CTA -->
              <div class="pt-space-sm mt-auto border-t border-white/[0.08]">
                <div class="flex items-baseline justify-between mb-space-sm">
                  <div>
                    <span
                      v-if="item.original_price && item.original_price > item.price"
                      class="font-body-sm text-body-sm line-through text-outline font-medium"
                    >
                      {{ formatRupiah(item.original_price) }}
                    </span>
                    <div v-if="item.price <= 0" class="font-headline-md text-headline-md text-secondary font-extrabold">GRATIS</div>
                    <div v-else class="font-headline-md text-headline-md text-primary font-extrabold">{{ formatRupiah(item.price) }}</div>
                  </div>
                  <span
                    v-if="getDiscountPercent(item) > 0"
                    class="text-secondary font-label-sm text-label-sm px-2 py-0.5 rounded-xl bg-secondary/10 font-bold border border-secondary/25"
                  >
                    Hemat {{ getDiscountPercent(item) }}%
                  </span>
                </div>

                <div v-if="item.has_file" class="grid grid-cols-2 gap-space-xs pt-1">
                  <button
                    @click="handleAddToCart(item)"
                    class="inline-flex items-center justify-center gap-1 py-2 px-3 rounded-xl bg-white/[0.05] text-primary font-label-md text-label-md hover:bg-white/[0.1] transition-colors text-center border border-white/[0.1] font-semibold"
                    type="button"
                  >
                    <span class="material-symbols-outlined text-[16px]">{{ hasInCart(item.id) ? 'check' : 'add_shopping_cart' }}</span>
                    <span>{{ hasInCart(item.id) ? 'Di Keranjang' : 'Keranjang' }}</span>
                  </button>
                  <button
                    @click="buyNow(item)"
                    class="btn-studio-primary inline-flex items-center justify-center gap-1 py-2 px-3 rounded-xl font-label-md text-label-md"
                    type="button"
                  >
                    <span class="material-symbols-outlined text-[16px]">{{ item.price <= 0 ? 'download' : 'bolt' }}</span>
                    <span>{{ item.price <= 0 ? 'Klaim Gratis' : 'Beli Instan' }}</span>
                  </button>
                </div>

                <div v-else class="pt-1">
                  <router-link
                    :to="`/produk/${item.slug || item.id}`"
                    class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-white/[0.04] text-on-surface-variant font-label-md text-label-md border border-white/[0.08] hover:text-primary transition-colors"
                  >
                    <span class="material-symbols-outlined text-[16px]">hourglass_top</span>
                    <span>File Sedang Disiapkan — Lihat Detail</span>
                  </router-link>
                </div>
              </div>
            </div>
          </article>

          <!-- Empty State -->
          <div v-if="filteredProducts.length === 0" class="col-span-full py-16 text-center studio-card rounded-xl p-8">
            <span class="material-symbols-outlined text-[48px] text-outline mb-3">inventory_2</span>
            <h3 class="font-headline-sm text-primary font-bold">
              {{ liveProducts.length === 0 ? 'Belum Ada Produk Digital yang Dirilis' : 'Tidak ada produk yang cocok' }}
            </h3>
            <p class="text-sm text-on-surface-variant mt-1 max-w-md mx-auto">
              {{ remoteSyncError ? remoteSyncError : (liveProducts.length === 0 ? 'Produk digital sedang disiapkan oleh tim kami. Silakan cek kembali dalam waktu dekat.' : 'Coba kata kunci pencarian lain atau reset filter yang aktif.') }}
            </p>
            <button
              v-if="activeCategory !== 'Semua' || priceFilter !== 'all' || searchQuery"
              @click="selectCategory('Semua'); priceFilter = 'all'; searchQuery = ''"
              type="button"
              class="mt-4 px-5 py-2 rounded-xl bg-white/[0.06] text-primary font-label-md text-label-md hover:bg-white/[0.12] border border-white/[0.1]"
            >
              Reset Filter
            </button>
          </div>
        </div>
      </section>
    </div>

    <!-- Quick View Modal -->
    <div
      v-if="quickViewProduct"
      @click.self="quickViewProduct = null"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md"
    >
      <div class="relative w-full max-w-2xl rounded-xl bg-[#11131a] border border-white/[0.12] p-6 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">
        <button
          @click="quickViewProduct = null"
          type="button"
          class="absolute top-4 right-4 p-1.5 rounded-xl text-outline hover:text-primary hover:bg-white/[0.06]"
        >
          <span class="material-symbols-outlined">close</span>
        </button>

        <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-start">
          <div class="sm:col-span-5 aspect-[16/10] sm:aspect-square rounded-xl overflow-hidden bg-surface-container border border-white/[0.08]">
            <img v-if="quickViewProduct.image" :src="quickViewProduct.image" :alt="quickViewProduct.title" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full flex items-center justify-center text-outline">
              <span class="material-symbols-outlined text-4xl">inventory_2</span>
            </div>
          </div>

          <div class="sm:col-span-7 space-y-3">
            <div class="flex items-center gap-2 text-xs">
              <span class="font-bold uppercase text-primary-container">{{ quickViewProduct.category }}</span>
              <span class="text-white/20">•</span>
              <span class="font-mono text-on-surface-variant">{{ quickViewProduct.version }}</span>
            </div>

            <h3 class="font-headline-md text-primary font-bold leading-snug">{{ quickViewProduct.title }}</h3>

            <p class="text-xs text-on-surface-variant leading-relaxed">
              {{ quickViewProduct.description }}
            </p>

            <ul v-if="quickViewProduct.highlights?.length" class="space-y-1.5 pt-1">
              <li
                v-for="(h, idx) in quickViewProduct.highlights.slice(0, 4)"
                :key="idx"
                class="flex items-start gap-2 text-xs text-on-surface"
              >
                <span class="material-symbols-outlined text-secondary text-[15px] shrink-0 mt-0.5">check_circle</span>
                <span>{{ h }}</span>
              </li>
            </ul>

            <div class="pt-3 border-t border-white/[0.08] flex items-center justify-between gap-3">
              <div>
                <span class="text-[11px] text-outline block">{{ quickViewProduct.license_type }}</span>
                <span v-if="quickViewProduct.price <= 0" class="font-headline-md text-secondary font-extrabold">GRATIS</span>
                <span v-else class="font-headline-md text-primary font-extrabold">{{ formatRupiah(quickViewProduct.price) }}</span>
              </div>
              <router-link
                :to="`/produk/${quickViewProduct.slug || quickViewProduct.id}`"
                @click="quickViewProduct = null"
                class="text-xs font-semibold text-primary-container hover:underline"
              >
                Halaman Lengkap →
              </router-link>
            </div>

            <div v-if="quickViewProduct.has_file" class="grid grid-cols-2 gap-2 pt-1">
              <button
                @click="handleAddToCart(quickViewProduct); quickViewProduct = null"
                type="button"
                class="py-2.5 px-3 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] border border-white/[0.1] text-primary text-xs font-bold"
              >
                {{ hasInCart(quickViewProduct.id) ? 'Lihat Keranjang' : '+ Keranjang' }}
              </button>
              <button
                @click="buyNow(quickViewProduct); quickViewProduct = null"
                type="button"
                class="btn-studio-primary py-2.5 px-3 rounded-xl text-xs"
              >
                {{ quickViewProduct.price <= 0 ? 'Klaim Gratis' : 'Beli Instan' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { products, productsLoaded, remoteSyncError, formatRupiah } from '@/data/mockData';
import { useCart } from '@/stores/cart';
import { handleSpotlightMove } from '@/utils/spotlight';

const router = useRouter();
const route = useRoute();
const { addToCart, hasInCart, openCartDrawer } = useCart();

const searchQuery = ref('');
const activeCategory = ref('Semua');
const priceFilter = ref('all');
const sortBy = ref('populer');
const quickViewProduct = ref(null);

const categories = ['Semua', 'UI Kit', 'Source Code', 'Template & OS', '3D & Grafis'];
const priceFilters = [
  { label: 'Semua Harga', value: 'all' },
  { label: 'Gratis (Rp 0)', value: 'free' },
  { label: 'Berbayar', value: 'paid' },
];

function syncCategoryFromQuery() {
  const qCat = typeof route.query.kategori === 'string' ? route.query.kategori : '';
  if (qCat && categories.includes(qCat)) {
    activeCategory.value = qCat;
  } else if (!qCat) {
    activeCategory.value = 'Semua';
  }
}

function selectCategory(cat) {
  activeCategory.value = cat;
  router.replace({
    path: '/produk',
    query: cat === 'Semua' ? {} : { kategori: cat },
  });
}

onMounted(syncCategoryFromQuery);
watch(() => route.query.kategori, syncCategoryFromQuery);

const liveProducts = computed(() => {
  return products.value.filter((p) => p.status === 'Live');
});

const filteredProducts = computed(() => {
  let list = liveProducts.value.filter((p) => {
    const matchCat = activeCategory.value === 'Semua' || p.category === activeCategory.value;
    const matchPrice =
      priceFilter.value === 'all' ||
      (priceFilter.value === 'free' && Number(p.price) <= 0) ||
      (priceFilter.value === 'paid' && Number(p.price) > 0);
    const q = searchQuery.value.toLowerCase().trim();
    const matchQ =
      !q ||
      p.title.toLowerCase().includes(q) ||
      (p.description && p.description.toLowerCase().includes(q)) ||
      (p.sku && p.sku.toLowerCase().includes(q));
    return matchCat && matchPrice && matchQ;
  });

  if (sortBy.value === 'terbaru') {
    list = [...list].reverse();
  } else if (sortBy.value === 'harga-rendah') {
    list = [...list].sort((a, b) => a.price - b.price);
  } else if (sortBy.value === 'harga-tinggi') {
    list = [...list].sort((a, b) => b.price - a.price);
  } else {
    list = [...list].sort((a, b) => (b.downloads || 0) - (a.downloads || 0));
  }

  return list;
});

function getDiscountPercent(item) {
  if (!item?.original_price || item.original_price <= item.price) return 0;
  return Math.round(((item.original_price - item.price) / item.original_price) * 100);
}

function openQuickView(item) {
  quickViewProduct.value = item;
}

function handleAddToCart(item) {
  if (!item.has_file) return;
  if (hasInCart(item.id)) {
    openCartDrawer();
  } else {
    addToCart(item, { openDrawer: true });
  }
}

function buyNow(item) {
  if (!item.has_file) return;
  addToCart(item, { openDrawer: false });
  router.push('/checkout');
}
</script>
