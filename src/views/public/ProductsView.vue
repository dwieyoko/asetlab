<template>
  <div>
    <div class="flex flex-col w-full relative">
      <!-- Ambient cyber glow backdrop decorations -->
      <div class="pointer-events-none absolute top-10 left-1/4 -translate-x-1/2 w-[580px] h-[340px] bg-primary-container/10 rounded-full blur-[140px] -z-10"></div>
      <div class="pointer-events-none absolute top-72 right-10 w-[420px] h-[380px] bg-secondary/10 rounded-full blur-[130px] -z-10"></div>

      <!-- Header & Discovery Area -->
      <section class="w-full px-margin-mobile md:px-margin pt-space-lg pb-space-xl">
        <div class="max-w-7xl mx-auto flex flex-col items-center text-center space-y-space-md">
          <div class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-high/70 backdrop-blur-md shadow-md text-secondary font-label-md text-label-md border border-outline-variant/25">
            <span class="w-2 h-2 rounded-full bg-secondary shadow-[0_0_8px_#4edea3]"></span>
            <span>Katalog Produk Digital Resmi</span>
            <span class="text-on-surface-variant font-normal">| {{ liveProducts.length }} Produk Live</span>
          </div>

          <h1 class="font-display-hero-mobile md:font-display-hero text-display-hero-mobile md:text-display-hero text-primary tracking-tight max-w-4xl">
            Produk Digital Siap Pakai untuk <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-container via-secondary to-primary-fixed">Mempercepat Proyek</span> Anda
          </h1>
          <p class="font-body-lg text-body-lg max-w-2xl text-on-surface">
            Komponen UI, source code web modern, template operasional, dan paket grafis siap pakai dengan lisensi resmi serta unduhan instan setelah pembayaran terverifikasi.
          </p>

          <!-- Search Bar -->
          <div class="w-full max-w-3xl pt-space-md">
            <div class="relative flex items-center bg-surface-container-lowest/90 backdrop-blur-xl rounded-full shadow-[0_10px_35px_-5px_rgba(0,0,0,0.5),0_0_20px_rgba(0,242,254,0.15)] p-2 border border-outline-variant/30">
              <div class="pl-4 pr-2 flex items-center text-primary-container">
                <span class="material-symbols-outlined text-[24px]">search</span>
              </div>
              <input
                v-model="searchQuery"
                class="w-full bg-transparent font-body-md text-body-md text-primary placeholder-on-surface-variant focus:outline-none"
                placeholder="Cari UI Kit, source code, template Notion, atau SKU..."
                type="text"
              />
              <button
                v-if="searchQuery"
                @click="searchQuery = ''"
                type="button"
                aria-label="Hapus pencarian"
                class="mr-3 text-outline hover:text-on-surface"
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
              class="px-space-md py-space-xs rounded-xl font-label-md text-label-md font-semibold transition-all border"
              :class="activeCategory === cat
                ? 'bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest font-bold shadow-[0_2px_12px_rgba(0,242,254,0.3)] border-transparent'
                : 'bg-surface-container-high/90 text-primary hover:text-primary-container hover:bg-surface-bright border-outline-variant/30'"
            >
              {{ cat }}
            </button>
          </div>
        </div>
      </section>

      <!-- Filter & Sort Controls Ribbon -->
      <section class="w-full px-margin-mobile md:px-margin pb-space-lg">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-space-md bg-surface-container-low/60 backdrop-blur-md rounded-xl p-space-md shadow-md border border-outline-variant/20">
          <div class="flex items-center gap-space-sm text-on-surface-variant font-label-md text-label-md">
            <span class="material-symbols-outlined text-primary-container text-[20px]">tune</span>
            <span>Menampilkan <strong class="text-primary font-bold">{{ filteredProducts.length }}</strong> dari {{ liveProducts.length }} Produk Live</span>
          </div>

          <div class="flex flex-wrap items-center gap-space-sm w-full sm:w-auto justify-end">
            <div class="relative inline-flex items-center bg-surface-container rounded-xl px-space-md py-space-xs shadow-sm border border-outline-variant/30">
              <span class="font-label-sm text-label-sm text-outline mr-2">URUTKAN:</span>
              <select v-model="sortBy" class="bg-transparent font-label-md text-label-md text-primary focus:outline-none cursor-pointer pr-4 appearance-none">
                <option class="bg-surface-container-high text-primary" value="populer">Terpopuler</option>
                <option class="bg-surface-container-high text-primary" value="terbaru">Terbaru</option>
                <option class="bg-surface-container-high text-primary" value="harga-rendah">Harga Terendah</option>
                <option class="bg-surface-container-high text-primary" value="harga-tinggi">Harga Tertinggi</option>
              </select>
              <span class="material-symbols-outlined text-[16px] text-on-surface-variant pointer-events-none ml-1">expand_more</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Product Catalog Grid -->
      <section class="w-full px-margin-mobile md:px-margin pb-space-xl">
        <div v-if="!productsLoaded" class="max-w-7xl mx-auto py-16 text-center rounded-xl bg-surface-container-low/70 border border-outline-variant/20">
          <span class="material-symbols-outlined text-4xl text-primary-container animate-spin">progress_activity</span>
          <p class="text-sm text-on-surface-variant mt-3">Memuat katalog produk digital...</p>
        </div>

        <div v-else class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
          <article
            v-for="item in filteredProducts"
            :key="item.id"
            class="group relative flex flex-col bg-surface-container-low/80 backdrop-blur-xl rounded-xl p-space-md shadow-xl hover:shadow-[0_12px_32px_rgba(0,242,254,0.18)] transition-all duration-300 border border-outline-variant/20"
          >
            <!-- Card Image Cover -->
            <router-link :to="`/produk/${item.slug || item.id}`" class="relative block w-full h-56 rounded-xl overflow-hidden bg-surface-container-highest">
              <img
                v-if="item.image"
                :src="item.image"
                :alt="item.title"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
              />
              <div v-else class="w-full h-full flex items-center justify-center text-outline">
                <span class="material-symbols-outlined text-5xl">inventory_2</span>
              </div>
              <div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-transparent to-transparent opacity-80"></div>

              <!-- Badges (hanya tampil berdasarkan kondisi nyata) -->
              <div class="absolute top-3 left-3 flex items-center gap-space-xs">
                <span
                  v-if="item.downloads >= 10"
                  class="px-space-sm py-0.5 rounded-full bg-secondary-container/90 backdrop-blur-md text-primary font-label-sm text-label-sm font-bold flex items-center gap-1 shadow-md"
                >
                  <span class="material-symbols-outlined text-[14px]">local_fire_department</span> Terlaris
                </span>
                <span class="px-space-sm py-0.5 rounded-full bg-surface-container-high/90 backdrop-blur-md text-primary font-label-sm text-label-sm border border-outline-variant/30">
                  {{ item.version || 'v1.0.0' }}
                </span>
              </div>

              <span
                class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-200 inline-flex items-center gap-1 px-space-md py-1 rounded-full bg-surface-container-high/90 text-primary-container font-label-sm text-label-sm backdrop-blur-md shadow-md"
              >
                <span class="material-symbols-outlined text-[16px]">visibility</span> Lihat Detail
              </span>
            </router-link>

            <!-- Content Area -->
            <div class="flex flex-col flex-1 pt-space-md space-y-space-sm">
              <div class="flex items-center justify-between">
                <span class="text-primary-container font-label-sm text-label-sm font-bold uppercase tracking-wider">{{ item.category }}</span>
                <div class="flex items-center gap-1.5 text-xs">
                  <span
                    class="px-2 py-0.5 rounded-xl font-semibold"
                    :class="item.has_file ? 'bg-secondary/15 text-secondary' : 'bg-amber-500/15 text-amber-300'"
                  >
                    {{ item.has_file ? 'Siap Unduh' : 'File Disiapkan' }}
                  </span>
                  <span v-if="item.downloads > 0" class="text-on-surface-variant font-medium">
                    • {{ item.downloads }} terjual
                  </span>
                </div>
              </div>

              <router-link :to="`/produk/${item.slug || item.id}`" class="font-headline-sm text-headline-sm text-primary group-hover:text-primary-container transition-colors line-clamp-1 font-bold">
                {{ item.title }}
              </router-link>

              <p class="font-body-sm text-body-sm line-clamp-2 text-on-surface">
                {{ item.description || 'Aset digital siap pakai dengan lisensi resmi dan dokumentasi lengkap.' }}
              </p>

              <!-- Price & CTA -->
              <div class="pt-space-sm mt-auto border-t border-surface-container-highest/30">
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
                    class="text-secondary font-label-sm text-label-sm px-2 py-0.5 rounded-xl bg-secondary/15 font-bold border border-secondary/30"
                  >
                    Hemat {{ getDiscountPercent(item) }}%
                  </span>
                </div>

                <div v-if="item.has_file" class="grid grid-cols-2 gap-space-xs pt-1">
                  <button
                    @click="handleAddToCart(item)"
                    class="inline-flex items-center justify-center gap-1 py-2 px-3 rounded-xl bg-surface-container-high text-primary font-label-md text-label-md hover:bg-surface-bright transition-colors text-center border border-outline-variant/30 font-semibold"
                    type="button"
                  >
                    <span class="material-symbols-outlined text-[16px]">{{ hasInCart(item.id) ? 'check' : 'add_shopping_cart' }}</span>
                    <span>{{ hasInCart(item.id) ? 'Di Keranjang' : 'Keranjang' }}</span>
                  </button>
                  <button
                    @click="buyNow(item)"
                    class="inline-flex items-center justify-center gap-1 py-2 px-3 rounded-xl bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest font-label-md text-label-md font-bold shadow-[0_2px_14px_rgba(0,242,254,0.3)] hover:brightness-110 transition-all"
                    type="button"
                  >
                    <span class="material-symbols-outlined text-[16px]">{{ item.price <= 0 ? 'download' : 'bolt' }}</span>
                    <span>{{ item.price <= 0 ? 'Klaim Gratis' : 'Beli Instan' }}</span>
                  </button>
                </div>

                <div v-else class="pt-1">
                  <router-link
                    :to="`/produk/${item.slug || item.id}`"
                    class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-surface-container-high text-on-surface-variant font-label-md text-label-md border border-outline-variant/30 hover:text-primary transition-colors"
                  >
                    <span class="material-symbols-outlined text-[16px]">hourglass_top</span>
                    <span>File Sedang Disiapkan — Lihat Detail</span>
                  </router-link>
                </div>
              </div>
            </div>
          </article>

          <!-- Empty State -->
          <div v-if="filteredProducts.length === 0" class="col-span-full py-16 text-center rounded-xl bg-surface-container-low/60 border border-outline-variant/20 p-8">
            <span class="material-symbols-outlined text-[48px] text-outline mb-3">inventory_2</span>
            <h3 class="font-headline-sm text-primary font-bold">
              {{ liveProducts.length === 0 ? 'Belum Ada Produk Digital yang Dirilis' : 'Tidak ada produk yang cocok' }}
            </h3>
            <p class="text-sm text-on-surface-variant mt-1 max-w-md mx-auto">
              {{ remoteSyncError ? remoteSyncError : (liveProducts.length === 0 ? 'Produk digital sedang disiapkan oleh tim kami. Silakan cek kembali dalam waktu dekat.' : 'Coba kata kunci pencarian lain atau pilih kategori Semua.') }}
            </p>
            <button
              v-if="activeCategory !== 'Semua' || searchQuery"
              @click="selectCategory('Semua'); searchQuery = ''"
              type="button"
              class="mt-4 px-5 py-2 rounded-xl bg-surface-container-high text-primary font-label-md text-label-md hover:bg-surface-bright"
            >
              Reset Filter
            </button>
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { products, productsLoaded, remoteSyncError, formatRupiah } from '@/data/mockData';
import { useCart } from '@/stores/cart';

const router = useRouter();
const route = useRoute();
const { addToCart, hasInCart, openCartDrawer } = useCart();

const searchQuery = ref('');
const activeCategory = ref('Semua');
const sortBy = ref('populer');

const categories = ['Semua', 'UI Kit', 'Source Code', 'Template & OS', '3D & Grafis'];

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
    const q = searchQuery.value.toLowerCase().trim();
    const matchQ =
      !q ||
      p.title.toLowerCase().includes(q) ||
      (p.description && p.description.toLowerCase().includes(q)) ||
      (p.sku && p.sku.toLowerCase().includes(q));
    return matchCat && matchQ;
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
