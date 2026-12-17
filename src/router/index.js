import { createRouter, createWebHistory } from 'vue-router';
import PublicLayout from '@/layouts/PublicLayout.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

import HomeView from '@/views/public/HomeView.vue';
import ProductsView from '@/views/public/ProductsView.vue';
import ProductDetailView from '@/views/public/ProductDetailView.vue';
import CheckoutView from '@/views/public/CheckoutView.vue';
import InvoiceView from '@/views/public/InvoiceView.vue';
import TrackOrderView from '@/views/public/TrackOrderView.vue';
import LicenseTermsView from '@/views/public/LicenseTermsView.vue';
import PortfolioView from '@/views/public/PortfolioView.vue';

import DashboardOverviewView from '@/views/admin/DashboardOverviewView.vue';
import OrdersManagementView from '@/views/admin/OrdersManagementView.vue';
import ProductsManagementView from '@/views/admin/ProductsManagementView.vue';
import TransactionsView from '@/views/admin/TransactionsView.vue';
import DigitalLicensesView from '@/views/admin/DigitalLicensesView.vue';
import CouponsManagementView from '@/views/admin/CouponsManagementView.vue';
import ConsultationsView from '@/views/admin/ConsultationsView.vue';

import LoginView from '@/views/auth/LoginView.vue';
import RegisterView from '@/views/auth/RegisterView.vue';
import ForgotPasswordView from '@/views/auth/ForgotPasswordView.vue';
import CustomerLibraryView from '@/views/account/CustomerLibraryView.vue';

import { isAuthenticated, isAdmin, authChecked, verifySession } from '@/stores/auth';

const DEFAULT_TITLE = 'asetlab.id — Katalog Produk Digital Siap Produksi & Studio Web';
const DEFAULT_DESCRIPTION =
  'Marketplace produk digital siap pakai: UI Kit Figma, Source Code Next.js & Vue, Template Notion OS, dan aset grafis berlisensi komersial dengan unduhan instan.';

const routes = [
  {
    path: '/',
    component: PublicLayout,
    children: [
      {
        path: '',
        name: 'Home',
        component: HomeView,
        meta: {
          title: DEFAULT_TITLE,
          description: DEFAULT_DESCRIPTION,
        },
      },
      {
        path: 'layanan',
        redirect: '/produk',
      },
      {
        path: 'produk',
        name: 'Products',
        component: ProductsView,
        meta: {
          title: 'Katalog Produk Digital — asetlab.id',
          description:
            'Jelajahi UI Kit Figma, Source Code aplikasi web, Template Notion OS, dan aset 3D siap produksi dengan lisensi resmi dan unduhan instan.',
        },
      },
      {
        path: 'produk/:slug',
        name: 'ProductDetail',
        component: ProductDetailView,
        meta: {
          title: 'Detail Produk Digital — asetlab.id',
          description: 'Spesifikasi teknis, tipe lisensi komersial, dan unduhan instan produk digital asetlab.id.',
        },
      },
      {
        path: 'checkout',
        name: 'Checkout',
        component: CheckoutView,
        meta: {
          title: 'Checkout Pesanan — asetlab.id',
          description: 'Selesaikan pembelian produk digital Anda secara aman via QRIS atau Virtual Account.',
          robots: 'noindex, nofollow',
        },
      },
      {
        path: 'transaksi/:invoice',
        name: 'Invoice',
        component: InvoiceView,
        meta: {
          title: 'Invoice & Unduhan — asetlab.id',
          description: 'Detail status pembayaran, license key, dan tautan unduhan privat produk digital.',
          robots: 'noindex, nofollow',
        },
      },
      {
        path: 'lacak-pesanan',
        name: 'TrackOrder',
        component: TrackOrderView,
        meta: {
          title: 'Lacak Pesanan & Kirim Ulang Invoice — asetlab.id',
          description: 'Cari invoice pembelian produk digital Anda dan kirim ulang tautan akses unduhan ke email.',
          robots: 'noindex, nofollow',
        },
      },
      {
        path: 'portofolio',
        name: 'Portfolio',
        component: PortfolioView,
        meta: {
          title: 'Portofolio & Bukti Karya — asetlab.id',
          description: 'Karya nyata, produk terpublikasi, dan rekam jejak pengembangan teknologi asetlab.id.',
        },
      },
      {
        path: 'lisensi',
        name: 'LicenseTerms',
        component: LicenseTermsView,
        meta: {
          title: 'Ketentuan Lisensi & Garansi — asetlab.id',
          description: 'Penjelasan lengkap tipe lisensi komersial, hak penggunaan, kuota unduhan, dan garansi teknis produk digital asetlab.id.',
        },
      },
      {
        path: 'akun',
        name: 'CustomerLibrary',
        component: CustomerLibraryView,
        meta: {
          requiresAuth: true,
          title: 'Library Produk & Akun Saya — asetlab.id',
          robots: 'noindex, nofollow',
        },
      },
    ],
  },
  {
    path: '/login',
    alias: '/masuk',
    name: 'Login',
    component: LoginView,
    meta: {
      guestOnly: true,
      title: 'Masuk ke Akun — asetlab.id',
      robots: 'noindex, nofollow',
    },
  },
  {
    path: '/register',
    alias: '/daftar',
    name: 'Register',
    component: RegisterView,
    meta: {
      guestOnly: true,
      title: 'Daftar Akun Baru — asetlab.id',
      robots: 'noindex, nofollow',
    },
  },
  {
    path: '/lupa-kata-sandi',
    alias: '/forgot-password',
    name: 'ForgotPassword',
    component: ForgotPasswordView,
    meta: {
      guestOnly: true,
      title: 'Reset Kata Sandi — asetlab.id',
      robots: 'noindex, nofollow',
    },
  },
  {
    path: '/admin',
    component: AdminLayout,
    meta: {
      requiresAuth: true,
      requiresAdmin: true,
      robots: 'noindex, nofollow',
    },
    children: [
      {
        path: '',
        name: 'Overview',
        component: DashboardOverviewView,
        meta: { title: 'Dashboard Overview — Admin asetlab.id' },
      },
      {
        path: 'pesanan',
        name: 'Pesanan & Proyek',
        component: OrdersManagementView,
        meta: { title: 'Manajemen Pesanan — Admin asetlab.id' },
      },
      {
        path: 'produk',
        name: 'Katalog Produk Digital',
        component: ProductsManagementView,
        meta: { title: 'Manajemen Produk Digital — Admin asetlab.id' },
      },
      {
        path: 'transaksi',
        name: 'Transaksi & Keuangan',
        component: TransactionsView,
        meta: { title: 'Laporan Transaksi — Admin asetlab.id' },
      },
      {
        path: 'lisensi',
        name: 'Order & Lisensi Digital',
        component: DigitalLicensesView,
        meta: { title: 'Order & Lisensi Digital — Admin asetlab.id' },
      },
      {
        path: 'kupon',
        name: 'Kupon Promo',
        component: CouponsManagementView,
        meta: { title: 'Manajemen Kupon — Admin asetlab.id' },
      },
      {
        path: 'konsultasi',
        name: 'Inbox Konsultasi',
        component: ConsultationsView,
        meta: { title: 'Inbox Konsultasi — Admin asetlab.id' },
      },
    ],
  },
  {
    path: '/dashboard',
    redirect: '/admin',
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition;
    }
    if (to.hash) {
      return { el: to.hash, behavior: 'smooth' };
    }
    return { top: 0, behavior: 'smooth' };
  },
});

// Global Navigation Guard untuk RBAC (Admin vs Client vs Guest)
router.beforeEach(async (to) => {
  if (!authChecked.value && isAuthenticated.value) {
    await verifySession();
  }

  const requiresAdmin = to.matched.some((r) => r.meta.requiresAdmin);
  const requiresAuth = to.matched.some((r) => r.meta.requiresAuth);
  const guestOnly = to.matched.some((r) => r.meta.guestOnly);

  if (requiresAdmin) {
    if (!isAuthenticated.value) {
      return { name: 'Login', query: { redirect: to.fullPath } };
    }
    if (!isAdmin.value) {
      return { name: 'CustomerLibrary' };
    }
  }

  if (requiresAuth && !isAuthenticated.value) {
    return { name: 'Login', query: { redirect: to.fullPath } };
  }

  if (guestOnly && isAuthenticated.value) {
    return isAdmin.value ? { path: '/admin' } : { path: '/akun' };
  }

  return true;
});

function setMetaTag(selector, attrName, attrValue, content) {
  if (typeof document === 'undefined') return;
  let el = document.querySelector(selector);
  if (!el) {
    el = document.createElement('meta');
    el.setAttribute(attrName, attrValue);
    document.head.appendChild(el);
  }
  el.setAttribute('content', content);
}

router.afterEach((to) => {
  if (typeof document === 'undefined') return;
  const matchedMeta = [...to.matched].reverse();
  const title = matchedMeta.find((m) => m.meta?.title)?.meta?.title || DEFAULT_TITLE;
  const description = matchedMeta.find((m) => m.meta?.description)?.meta?.description || DEFAULT_DESCRIPTION;
  const robots = matchedMeta.find((m) => m.meta?.robots)?.meta?.robots || 'index, follow';

  document.title = title;
  setMetaTag('meta[name="description"]', 'name', 'description', description);
  setMetaTag('meta[name="robots"]', 'name', 'robots', robots);
  setMetaTag('meta[property="og:title"]', 'property', 'og:title', title);
  setMetaTag('meta[property="og:description"]', 'property', 'og:description', description);
  setMetaTag('meta[property="og:url"]', 'property', 'og:url', window.location.href);

  const canonical = document.querySelector('link[rel="canonical"]');
  if (canonical) {
    canonical.setAttribute('href', `${window.location.origin}${to.path}`);
  }
});

export default router;
