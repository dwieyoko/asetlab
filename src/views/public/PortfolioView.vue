<template>
  <div class="w-full relative overflow-hidden pb-20">
    <!-- Atmospheric Glow Accents -->
    <div class="absolute -top-40 left-1/4 w-[500px] h-[500px] rounded-full bg-primary-container/10 blur-[130px] pointer-events-none -z-10"></div>
    <div class="absolute top-96 right-10 w-[420px] h-[420px] rounded-full bg-secondary/10 blur-[120px] pointer-events-none -z-10"></div>

    <!-- Header Section -->
    <section class="w-full px-margin-mobile md:px-margin pt-space-xl pb-space-lg">
      <div class="max-w-6xl mx-auto flex flex-col md:flex-row md:items-end justify-between gap-space-lg">
        <div class="max-w-3xl">
          <div class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-surface-container-high/60 backdrop-blur-md mb-space-md border border-outline-variant/25">
            <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
            <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary">Karya Nyata &amp; Bukti Produksi</span>
          </div>
          <h1 class="font-headline-lg text-headline-lg md:text-[44px] md:leading-[52px] text-primary font-extrabold tracking-tight">
            Portofolio &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-container to-secondary">Rekam Jejak Terverifikasi</span>
          </h1>
          <p class="font-body-lg text-body-lg text-on-surface-variant mt-space-sm leading-relaxed">
            Kami hanya menampilkan proyek nyata dan produk digital terpublikasi yang dapat Anda verifikasi langsung kualitas kode, desain, dan hasilnya.
          </p>
        </div>
      </div>
    </section>

    <!-- Verified Case Studies (hanya tampil jika ada data portofolio nyata) -->
    <section v-if="portfolioProjects.length > 0" class="w-full px-margin-mobile md:px-margin pb-space-xl space-y-8">
      <div class="max-w-6xl mx-auto flex items-center gap-space-xs sm:gap-space-sm overflow-x-auto pb-2">
        <button
          v-for="tab in filterTabs"
          :key="tab.value"
          @click="activeFilter = tab.value"
          type="button"
          class="px-space-lg py-space-xs rounded-full font-label-md text-label-md transition-all duration-300 whitespace-nowrap"
          :class="activeFilter === tab.value
            ? 'bg-gradient-to-r from-primary-container to-secondary text-on-primary shadow-[0_4px_18px_rgba(0,242,254,0.35)] font-bold'
            : 'bg-surface-container-high/60 text-on-surface-variant hover:text-primary hover:bg-surface-container-highest'"
        >
          {{ tab.label }}
        </button>
      </div>

      <div class="max-w-6xl mx-auto space-y-space-xl">
        <article
          v-for="project in filteredProjects"
          :key="project.id"
          class="group rounded-3xl bg-surface-container-low/90 border border-outline-variant/25 p-space-lg md:p-space-xl shadow-2xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center"
        >
          <div class="lg:col-span-7 space-y-4">
            <div class="flex flex-wrap items-center gap-2">
              <span class="px-3 py-1 rounded-full bg-primary-container/15 text-primary-container text-xs font-bold">{{ project.categoryLabel }}</span>
              <span v-if="project.year" class="px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant text-xs">{{ project.year }}</span>
            </div>
            <h2 class="font-headline-lg text-primary font-bold">{{ project.title }}</h2>
            <p class="font-body-md text-on-surface-variant leading-relaxed">{{ project.summary }}</p>

            <div v-if="project.techStack?.length" class="flex flex-wrap gap-2">
              <span
                v-for="tech in project.techStack"
                :key="tech"
                class="px-3 py-1 rounded-full bg-surface-container-highest text-primary text-xs font-medium"
              >
                {{ tech }}
              </span>
            </div>

            <div v-if="project.testimonial?.quote" class="p-4 rounded-2xl bg-surface-container-lowest/80 border border-outline-variant/20">
              <p class="text-sm text-on-surface italic">“{{ project.testimonial.quote }}”</p>
              <p class="text-xs text-secondary font-semibold mt-1.5">— {{ project.testimonial.author }}</p>
            </div>

            <div v-if="project.liveUrl" class="pt-2">
              <a
                :href="project.liveUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary text-sm font-bold"
              >
                <span>Kunjungi Situs Live</span>
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-5">
            <div class="rounded-2xl overflow-hidden bg-surface-container-lowest border border-outline-variant/25">
              <img
                v-if="project.image"
                :src="project.image"
                :alt="project.title"
                class="w-full h-72 object-cover"
              />
            </div>
          </div>
        </article>
      </div>
    </section>

    <!-- Empty Curated Portfolio State + Live Products Proof -->
    <section v-else class="w-full px-margin-mobile md:px-margin pb-space-xl">
      <div class="max-w-6xl mx-auto space-y-10">
        <div class="rounded-3xl bg-surface-container-low/90 border border-outline-variant/30 p-8 md:p-12 space-y-6">
          <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container/15 text-primary-container text-xs font-bold">
                <span class="material-symbols-outlined text-[16px]">verified</span>
                Kebijakan Transparansi Portofolio
              </span>
              <h2 class="font-headline-md text-primary font-bold">
                Portofolio Proyek Klien Sedang Dikurasi
              </h2>
              <p class="font-body-md text-on-surface-variant leading-relaxed">
                Untuk menjaga kredibilitas dan kepercayaan pelanggan, kami telah membersihkan seluruh proyek fiktif dan hanya akan mempublikasikan studi kasus dengan tautan live, tangkapan layar asli, serta testimoni klien yang terverifikasi.
              </p>
            </div>
            <router-link
              to="/produk"
              class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-bold text-sm shrink-0 shadow-[0_4px_20px_rgba(0,242,254,0.35)] hover:brightness-110 transition-all"
            >
              <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
              <span>Uji Kualitas Lewat Produk Kami</span>
            </router-link>
          </div>
        </div>

        <!-- Tangible Proof: Live Digital Products Published -->
        <div v-if="liveProducts.length > 0" class="space-y-5">
          <div class="flex items-center justify-between">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-secondary">Bukti Karya Tersedia</span>
              <h3 class="font-headline-md text-primary font-bold mt-1">Produk Digital yang Dapat Anda Uji Langsung</h3>
            </div>
            <router-link to="/produk" class="text-xs font-bold text-primary-container hover:underline flex items-center gap-1">
              Semua Produk <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </router-link>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <router-link
              v-for="item in liveProducts.slice(0, 3)"
              :key="item.id"
              :to="`/produk/${item.slug || item.id}`"
              class="group rounded-2xl bg-surface-container-low border border-outline-variant/25 hover:border-primary-container/40 overflow-hidden transition-all flex flex-col"
            >
              <div class="h-44 bg-surface-container-highest overflow-hidden">
                <img v-if="item.image" :src="item.image" :alt="item.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
              </div>
              <div class="p-5 space-y-2 flex-1 flex flex-col justify-between">
                <div>
                  <span class="text-[11px] font-bold uppercase text-primary-container">{{ item.category }} • {{ item.version }}</span>
                  <h4 class="font-headline-sm text-primary font-bold line-clamp-1 mt-1">{{ item.title }}</h4>
                  <p class="text-xs text-on-surface-variant line-clamp-2 mt-1">{{ item.description }}</p>
                </div>
                <div class="pt-3 flex items-center justify-between border-t border-outline-variant/20">
                  <span class="font-bold text-secondary text-sm">{{ formatRupiah(item.price) }}</span>
                  <span class="text-xs text-primary-container font-semibold">Lihat Detail →</span>
                </div>
              </div>
            </router-link>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { portfolioProjects } from '@/data/portfolioData';
import { products, formatRupiah } from '@/data/mockData';

const activeFilter = ref('all');
const filterTabs = [
  { label: 'Semua Proyek', value: 'all' },
  { label: 'Web Platform', value: 'web-platform' },
  { label: 'Design System & UI', value: 'ui-system' },
];

const filteredProjects = computed(() => {
  if (activeFilter.value === 'all') return portfolioProjects;
  return portfolioProjects.filter((p) => p.category === activeFilter.value);
});

const liveProducts = computed(() =>
  products.value.filter((p) => p.status === 'Live')
);
</script>
