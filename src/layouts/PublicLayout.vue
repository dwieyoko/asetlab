<template>
  <div class="min-h-screen flex flex-col bg-background text-on-surface">
    <!-- Fixed Navigation Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-[#09090b]/85 backdrop-blur-md border-b border-white/[0.08]">
      <div class="h-20 w-full px-margin-mobile md:px-margin flex items-center justify-between">
        <!-- Brand Logo -->
        <div class="flex items-center gap-space-md">
          <BrandLogo to="/" size="md" />
        </div>

        <!-- Desktop Navigation Links -->
        <nav class="hidden lg:flex items-center gap-space-lg" aria-label="Navigasi Utama">
          <router-link
            to="/"
            class="transition-colors font-label-lg text-label-lg px-space-md py-space-xs rounded-xl"
            :class="$route.path === '/' ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface'"
          >
            Beranda
          </router-link>
          <router-link
            to="/produk"
            class="transition-colors font-label-lg text-label-lg px-space-md py-space-xs rounded-xl"
            :class="$route.path.startsWith('/produk') ? 'bg-surface-container-high text-primary font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface'"
          >
            Produk Digital
          </router-link>
          <router-link
            to="/portofolio"
            class="transition-colors font-label-lg text-label-lg px-space-md py-space-xs rounded-xl"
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
              :key="cartCount"
              class="cart-badge-pop absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-secondary text-on-secondary text-[10px] font-extrabold flex items-center justify-center shadow"
            >
              {{ cartCount }}
            </span>
          </button>

          <!-- Guest Auth Link (subtle, non-intrusive) -->
          <template v-if="!isAuthenticated">
            <router-link
              to="/login"
              class="hidden md:inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-on-surface-variant hover:text-white hover:bg-surface-container font-label-md transition-colors"
              title="Masuk untuk akses Library Pembeli atau Admin"
            >
              <span class="material-symbols-outlined text-[18px]">lock</span>
              <span>Masuk</span>
            </router-link>
          </template>

          <!-- Authenticated User Controls -->
          <template v-else>
            <router-link
              v-if="isAdmin"
              to="/admin"
              class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-surface-container-high hover:bg-surface-container-highest text-secondary text-label-sm font-semibold border border-secondary/20 transition-all hover:scale-105"
              title="Akses Portal Dashboard Admin"
            >
              <span class="material-symbols-outlined text-[16px]">dashboard</span>
              <span>Dashboard Admin</span>
            </router-link>

            <router-link
              to="/akun"
              class="hidden md:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-surface-container hover:bg-surface-container-high border border-outline-variant/30 text-xs text-on-surface hover:text-primary transition-colors"
              title="Library Produk & Riwayat Transaksi Saya"
            >
              <span class="w-2 h-2 rounded-full bg-secondary"></span>
              <span class="font-semibold max-w-[120px] truncate">{{ user?.name || user?.email }}</span>
            </router-link>

            <button
              @click="handleLogout"
              type="button"
              class="hidden md:inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-on-surface-variant hover:text-error hover:bg-error-container/20 font-label-md transition-colors"
              title="Keluar dari akun"
            >
              <span class="material-symbols-outlined text-[18px]">logout</span>
              <span>Keluar</span>
            </button>
          </template>

          <router-link
            to="/produk"
            class="btn-studio-primary inline-flex items-center justify-center px-space-lg py-space-sm rounded-xl font-label-lg text-label-lg"
          >
            Jelajahi Produk
          </router-link>

          <!-- Mobile Menu Button -->
          <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            type="button"
            aria-label="Toggle menu navigasi"
            class="lg:hidden p-2 text-on-surface rounded-xl hover:bg-surface-container"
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
          <router-link @click="mobileMenuOpen = false" to="/login" class="py-2 text-on-surface-variant hover:text-primary flex items-center gap-2 text-sm">
            <span class="material-symbols-outlined text-[18px]">lock</span> Masuk ke Akun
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

    <!-- Main View with Smooth Page Transition -->
    <main class="flex-1 pt-20 w-full overflow-hidden">
      <router-view v-slot="{ Component }">
        <Transition name="page-fade" mode="out-in">
          <component :is="Component" />
        </Transition>
      </router-view>
    </main>

    <!-- Global Footer -->
    <footer class="w-full bg-[#09090b] border-t border-white/[0.08] py-10 mt-auto">
      <div class="w-full px-margin-mobile md:px-margin space-y-8">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
          <div class="space-y-2.5 max-w-md">
            <BrandLogo to="/" size="md" />
            <p class="text-xs text-on-surface-variant leading-relaxed">
              Platform aset digital siap pakai untuk developer, desainer, dan tim produk. Unduh instan dengan lisensi resmi.
            </p>
          </div>

          <nav aria-label="Footer Navigasi" class="flex flex-wrap items-center gap-x-6 gap-y-2.5 text-sm">
            <router-link to="/produk" class="text-on-surface-variant hover:text-primary transition-colors">Katalog</router-link>
            <router-link to="/portofolio" class="text-on-surface-variant hover:text-primary transition-colors">Portofolio</router-link>
            <router-link to="/lacak-pesanan" class="text-on-surface-variant hover:text-primary transition-colors">Lacak Pesanan</router-link>
            <router-link to="/lisensi" class="text-on-surface-variant hover:text-primary transition-colors">Lisensi &amp; Garansi</router-link>
            <router-link v-if="!isAuthenticated" to="/login" class="text-on-surface-variant hover:text-primary transition-colors">Masuk</router-link>
            <router-link v-else to="/akun" class="text-primary hover:underline transition-colors font-medium">Library Saya</router-link>
            <router-link
              v-if="isAdmin"
              to="/admin"
              class="text-secondary hover:underline transition-colors inline-flex items-center gap-1 font-medium"
            >
              <span class="material-symbols-outlined text-[16px]">admin_panel_settings</span>
              <span>Admin</span>
            </router-link>
          </nav>
        </div>

        <div class="pt-6 border-t border-white/[0.06] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-outline">
          <span>© 2026 asetlab.id. Seluruh hak cipta dilindungi.</span>
          <span class="inline-flex items-center gap-2 text-on-surface-variant">
            <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
            Pengiriman Otomatis 24/7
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
