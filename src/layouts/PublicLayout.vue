<template>
  <div class="min-h-screen flex flex-col bg-background text-on-surface">
    <!-- Fixed Navigation Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-surface/80 backdrop-blur-xl border-b border-outline-variant/30 shadow-[0_1px_8px_rgba(0,0,0,0.4)]">
      <div class="h-20 w-full px-margin-mobile md:px-margin flex items-center justify-between">
        <!-- Brand Logo -->
        <div class="flex items-center gap-space-md">
          <BrandLogo to="/" size="md" />
        </div>

        <!-- Desktop Navigation Links -->
        <nav class="hidden lg:flex items-center gap-space-lg" aria-label="Navigasi Utama">
          <router-link
            to="/"
            class="transition-colors font-label-lg text-label-lg px-space-md py-space-xs rounded-full"
            :class="$route.path === '/' ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface'"
          >
            Beranda
          </router-link>
          <router-link
            to="/produk"
            class="transition-colors font-label-lg text-label-lg px-space-md py-space-xs rounded-full"
            :class="$route.path.startsWith('/produk') ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface'"
          >
            Produk Digital
          </router-link>
          <router-link
            to="/portofolio"
            class="transition-colors font-label-lg text-label-lg px-space-md py-space-xs rounded-full"
            :class="$route.path.startsWith('/portofolio') ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface'"
          >
            Portofolio
          </router-link>
        </nav>

        <!-- Right Action Buttons -->
        <div class="flex items-center gap-space-sm sm:gap-space-md">
          <!-- Cart Button with Live Badge -->
          <button
            @click="openCartDrawer"
            type="button"
            class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-surface-container hover:bg-surface-container-high border border-outline-variant/30 text-on-surface hover:text-primary-container transition-all"
            title="Keranjang Produk Digital"
            aria-label="Buka keranjang belanja"
          >
            <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
            <span
              v-if="cartCount > 0"
              class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest text-[10px] font-extrabold flex items-center justify-center shadow"
            >
              {{ cartCount }}
            </span>
          </button>

          <!-- Guest Auth Links -->
          <template v-if="!isAuthenticated">
            <router-link
              to="/login"
              class="hidden md:inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full text-on-surface-variant hover:text-white hover:bg-surface-container font-label-md transition-colors"
            >
              <span class="material-symbols-outlined text-[18px]">lock</span>
              <span>Masuk</span>
            </router-link>

            <router-link
              to="/register"
              class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container-high hover:bg-surface-container-highest text-secondary text-label-sm font-semibold border border-secondary/20 transition-all hover:scale-105"
            >
              <span class="material-symbols-outlined text-[16px]">person_add</span>
              <span>Daftar</span>
            </router-link>
          </template>

          <!-- Authenticated User Controls -->
          <template v-else>
            <router-link
              v-if="isAdmin"
              to="/admin"
              class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container-high hover:bg-surface-container-highest text-secondary text-label-sm font-semibold border border-secondary/20 transition-all hover:scale-105"
              title="Akses Portal Dashboard Admin"
            >
              <span class="material-symbols-outlined text-[16px]">dashboard</span>
              <span>Dashboard Admin</span>
            </router-link>

            <router-link
              to="/akun"
              class="hidden md:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high border border-outline-variant/30 text-xs text-on-surface hover:text-primary transition-colors"
              title="Library Produk & Riwayat Transaksi Saya"
            >
              <span class="w-2 h-2 rounded-full bg-secondary"></span>
              <span class="font-semibold max-w-[120px] truncate">{{ user?.name || user?.email }}</span>
            </router-link>

            <button
              @click="handleLogout"
              type="button"
              class="hidden md:inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-on-surface-variant hover:text-error hover:bg-error-container/20 font-label-md transition-colors"
              title="Keluar dari akun"
            >
              <span class="material-symbols-outlined text-[18px]">logout</span>
              <span>Keluar</span>
            </button>
          </template>

          <router-link
            to="/produk"
            class="inline-flex items-center justify-center px-space-lg py-space-sm rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-label-lg text-label-lg font-bold shadow-[0_4px_20px_rgba(0,242,254,0.35)] hover:brightness-110 transition-all duration-300"
          >
            Jelajahi Produk
          </router-link>

          <!-- Mobile Menu Button -->
          <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            type="button"
            aria-label="Toggle menu navigasi"
            class="lg:hidden p-2 text-on-surface rounded-lg hover:bg-surface-container"
          >
            <span class="material-symbols-outlined">{{ mobileMenuOpen ? 'close' : 'menu' }}</span>
          </button>
        </div>
      </div>

      <!-- Mobile Dropdown -->
      <div v-if="mobileMenuOpen" class="lg:hidden bg-surface-container-high border-b border-outline-variant/30 px-6 py-4 flex flex-col gap-3">
        <router-link @click="mobileMenuOpen = false" to="/" class="py-2 text-on-surface hover:text-primary">Beranda</router-link>
        <router-link @click="mobileMenuOpen = false" to="/produk" class="py-2 text-on-surface hover:text-primary">Produk Digital</router-link>
        <router-link @click="mobileMenuOpen = false" to="/portofolio" class="py-2 text-on-surface hover:text-primary">Portofolio</router-link>
        <router-link @click="mobileMenuOpen = false" to="/checkout" class="py-2 text-on-surface hover:text-primary">Checkout</router-link>
        <template v-if="!isAuthenticated">
          <router-link @click="mobileMenuOpen = false" to="/login" class="py-2 text-on-surface hover:text-primary flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">lock</span> Masuk ke Akun
          </router-link>
          <router-link @click="mobileMenuOpen = false" to="/register" class="py-2 text-secondary hover:underline flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">person_add</span> Daftar Akun Baru
          </router-link>
        </template>
        <template v-else>
          <router-link @click="mobileMenuOpen = false" to="/akun" class="py-2 text-primary font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">folder_zip</span> Library &amp; Akun Saya
          </router-link>
          <router-link v-if="isAdmin" @click="mobileMenuOpen = false" to="/admin" class="py-2 text-secondary font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">dashboard</span> Portal Dashboard Admin
          </router-link>
          <button @click="handleLogout" type="button" class="py-2 text-left text-error font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">logout</span> Keluar ({{ user?.name }})
          </button>
        </template>
      </div>
    </header>

    <!-- Main View with Top Spacing for Fixed Nav -->
    <main class="flex-1 pt-20 w-full overflow-hidden">
      <router-view />
    </main>

    <!-- Global Footer -->
    <footer class="w-full bg-surface-container-lowest border-t border-outline-variant/20 pt-space-xl pb-space-lg mt-auto">
      <div class="w-full px-margin-mobile md:px-margin">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter mb-space-xl">
          <div class="space-y-space-md">
            <div class="flex items-center gap-space-sm">
              <BrandLogo to="/" size="md" />
            </div>
            <p class="font-body-md text-body-md text-on-surface leading-relaxed">
              Platform aset digital siap produksi untuk developer, desainer, dan tim produk di Indonesia. Unduh instan dengan lisensi resmi.
            </p>
            <div class="flex items-center gap-2 text-on-surface-variant text-sm">
              <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
              <span>Pengiriman Otomatis 24/7</span>
            </div>
          </div>

          <div class="space-y-space-sm">
            <h4 class="font-label-lg text-label-lg text-primary tracking-wide">Katalog Produk Digital</h4>
            <ul class="space-y-space-xs">
              <li><router-link :to="{ path: '/produk', query: { kategori: 'UI Kit' } }" class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors">UI Kit &amp; Design System</router-link></li>
              <li><router-link :to="{ path: '/produk', query: { kategori: 'Source Code' } }" class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors">Source Code &amp; Starter</router-link></li>
              <li><router-link :to="{ path: '/produk', query: { kategori: 'Template & OS' } }" class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors">Template &amp; Notion OS</router-link></li>
              <li><router-link :to="{ path: '/produk', query: { kategori: '3D & Grafis' } }" class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors">Aset 3D &amp; Grafis</router-link></li>
            </ul>
          </div>

          <div class="space-y-space-sm">
            <h4 class="font-label-lg text-label-lg text-primary tracking-wide">Portal Akses</h4>
            <ul class="space-y-space-xs">
              <li><router-link to="/portofolio" class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors">Portofolio &amp; Bukti Karya</router-link></li>
              <li><router-link to="/checkout" class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors">Keranjang &amp; Checkout</router-link></li>
              <li v-if="!isAuthenticated"><router-link to="/login" class="font-body-md text-body-md text-on-surface hover:text-primary transition-colors">Masuk ke Akun</router-link></li>
              <li v-if="!isAuthenticated"><router-link to="/register" class="font-body-md text-body-md text-secondary hover:underline transition-colors">Daftar Anggota Baru</router-link></li>
              <li v-if="isAuthenticated"><router-link to="/akun" class="font-body-md text-body-md text-primary hover:underline transition-colors">Library Produk Saya</router-link></li>
              <li v-if="isAdmin"><router-link to="/admin" class="font-body-md text-body-md text-secondary hover:underline transition-colors flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">admin_panel_settings</span> Dashboard Admin</router-link></li>
            </ul>
          </div>

          <div class="space-y-space-sm">
            <h4 class="font-label-lg text-label-lg text-primary tracking-wide">Keamanan &amp; Lisensi</h4>
            <ul class="space-y-2 text-xs text-on-surface-variant">
              <li class="flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] text-secondary shrink-0 mt-0.5">verified_user</span>
                <span>Checkout Guest &amp; Member dengan verifikasi pembayaran otomatis.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] text-primary-container shrink-0 mt-0.5">key</span>
                <span>License key unik dan akses unduhan privat terenkripsi.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] text-secondary shrink-0 mt-0.5">folder_zip</span>
                <span>Semua produk terverifikasi siap unduh sebelum dipublikasikan.</span>
              </li>
            </ul>
          </div>
        </div>

        <div class="pt-space-lg border-t border-outline-variant/15 flex flex-col sm:flex-row items-center justify-between gap-space-md text-on-surface font-body-sm text-body-sm">
          <span>© 2026 asetlab.id. Seluruh hak cipta dilindungi.</span>
          <span class="text-on-surface-variant flex items-center gap-1">
            <span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
            AsetLab Digital Commerce Platform
          </span>
        </div>
      </div>
    </footer>

    <!-- Slide-Over Shopping Cart Drawer -->
    <CartDrawer />
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import BrandLogo from '@/components/BrandLogo.vue';
import CartDrawer from '@/components/CartDrawer.vue';
import { useAuth } from '@/stores/auth';
import { useCart } from '@/stores/cart';

const router = useRouter();
const { user, isAuthenticated, isAdmin, logout } = useAuth();
const { count: cartCount, openCartDrawer } = useCart();

const mobileMenuOpen = ref(false);

function handleLogout() {
  logout();
  mobileMenuOpen.value = false;
  router.push('/');
}
</script>
