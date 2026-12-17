<template>
  <div class="bg-[#0a0e17] font-body-md text-[#dfe2ef] antialiased min-h-screen flex flex-col justify-between selection:bg-primary-container selection:text-surface-container-lowest relative overflow-x-hidden">
    <div class="pointer-events-none fixed inset-0 z-0 flex items-center justify-center">
      <div class="absolute -top-32 -left-32 w-[650px] h-[650px] rounded-full bg-[#00f2fe]/10 blur-[150px]"></div>
      <div class="absolute top-1/3 -right-24 w-[600px] h-[600px] rounded-full bg-[#10b981]/10 blur-[160px]"></div>
    </div>

    <header class="relative z-20 w-full px-gutter-mobile lg:px-gutter py-space-md border-b border-white/5">
      <div class="w-full max-w-7xl mx-auto flex items-center justify-between gap-space-md">
        <router-link to="/" class="inline-flex items-center gap-space-xs text-[#94a3b8] hover:text-white transition-colors py-space-xs px-space-sm rounded-xl bg-[#131926]/60 border border-slate-800/80 hover:border-slate-700 font-label-md text-label-md">
          <span class="material-symbols-outlined text-[18px]">arrow_back</span>
          <span>Kembali ke Beranda</span>
        </router-link>
        <div class="flex items-center gap-space-xs px-3 py-1.5 rounded-xl bg-[#131926]/80 border border-emerald-500/30 text-[#4edea3] font-label-sm text-label-sm">
          <span class="material-symbols-outlined text-[15px] text-[#4edea3]">verified_user</span>
          <span class="tracking-wide">Koneksi Terenkripsi HTTPS</span>
        </div>
      </div>
    </header>

    <main class="relative z-10 w-full flex-1 flex flex-col items-center justify-center px-gutter-mobile lg:px-gutter py-space-lg">
      <div class="w-full max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-space-lg lg:gap-space-xl items-center">
        <!-- Left Column: Honest Account Value Proposition -->
        <div class="lg:col-span-6 flex flex-col gap-space-lg text-left">
          <div>
            <BrandLogo to="/" size="md" />
          </div>

          <div class="flex flex-col gap-space-xs">
            <h1 class="font-display-hero text-headline-lg lg:text-display-hero text-white font-extrabold tracking-tight leading-tight">
              Akses Library <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#00f2fe] via-[#6ff6ff] to-[#4edea3]">Produk Digital</span> Anda
            </h1>
            <p class="font-body-lg text-body-lg text-[#cbd5e1] max-w-xl leading-relaxed">
              Masuk untuk melihat daftar lisensi aktif, mengunduh ulang file produk digital, dan memantau riwayat invoice Anda di satu tempat.
            </p>
          </div>

          <div class="space-y-3">
            <div class="p-4 rounded-xl bg-[#131926]/80 border border-[#1e293b] flex items-start gap-3">
              <span class="material-symbols-outlined text-[#00f2fe] text-[20px] shrink-0 mt-0.5">folder_zip</span>
              <div>
                <p class="text-sm font-bold text-white">Unduh Ulang Kapan Saja</p>
                <p class="text-xs text-[#94a3b8] mt-0.5">Seluruh produk yang telah dibayar tersimpan rapi lengkap dengan license key unik.</p>
              </div>
            </div>
            <div class="p-4 rounded-xl bg-[#131926]/80 border border-[#1e293b] flex items-start gap-3">
              <span class="material-symbols-outlined text-[#4edea3] text-[20px] shrink-0 mt-0.5">sync</span>
              <div>
                <p class="text-sm font-bold text-white">Sinkronisasi Pembelian Guest</p>
                <p class="text-xs text-[#94a3b8] mt-0.5">Pernah membeli sebagai guest? Daftar dengan email yang sama untuk mengklaim riwayat pesanan Anda secara otomatis.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Login Form -->
        <div class="lg:col-span-6 w-full max-w-xl mx-auto">
          <div class="relative rounded-xl bg-[#131926]/95 border border-[#1e293b] hover:border-[#00f2fe]/40 transition-colors backdrop-blur-2xl p-space-lg lg:p-space-xl shadow-[0_12px_48px_rgba(0,0,0,0.65)] flex flex-col gap-space-md">
            <div class="absolute top-0 left-8 right-8 h-[2px] bg-gradient-to-r from-transparent via-[#00f2fe] to-transparent opacity-80"></div>

            <div class="flex flex-col gap-space-xs text-left">
              <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm uppercase tracking-widest text-[#00f2fe] font-semibold">Portal Akun</span>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-xl bg-[#00f2fe]/10 border border-[#00f2fe]/30 text-[#00f2fe] font-label-sm text-label-sm">
                  <span class="material-symbols-outlined text-[14px]">lock</span> JWT Auth
                </span>
              </div>
              <h2 class="font-headline-lg text-headline-lg text-white font-bold tracking-tight">Masuk ke Akun Anda</h2>
              <p class="font-body-md text-body-md text-[#cbd5e1]">
                Gunakan email dan kata sandi yang terdaftar di asetlab.id.
              </p>
            </div>

            <form @submit.prevent="handleLogin" class="flex flex-col gap-space-md">
              <div v-if="errorMessage" class="p-3.5 rounded-xl bg-red-500/10 border border-red-500/40 text-red-300 text-xs flex items-start gap-2.5 text-left">
                <span class="material-symbols-outlined text-[18px] text-red-400 shrink-0">error</span>
                <span>{{ errorMessage }}</span>
              </div>

              <div class="flex flex-col gap-space-xs text-left">
                <label class="font-label-lg text-label-lg text-white" for="emailInput">Alamat Email</label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined absolute left-space-md text-[#94a3b8] text-[20px] pointer-events-none">mail</span>
                  <input id="emailInput" v-model="email" type="email" required placeholder="nama@email.com" class="w-full bg-[#1e2433] text-white font-body-md text-body-md rounded-xl pl-11 pr-space-md py-3 placeholder:text-slate-500 border border-slate-700/80 focus:border-[#00f2fe] focus:outline-none focus:ring-2 focus:ring-[#00f2fe]/20 transition-all duration-200 shadow-inner" />
                </div>
              </div>

              <div class="flex flex-col gap-space-xs text-left">
                <div class="flex items-center justify-between">
                  <label class="font-label-lg text-label-lg text-white" for="passwordInput">Kata Sandi</label>
                  <router-link to="/lupa-kata-sandi" class="font-label-sm text-label-sm text-[#00f2fe] hover:underline">
                    Lupa Kata Sandi?
                  </router-link>
                </div>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined absolute left-space-md text-[#94a3b8] text-[20px] pointer-events-none">key</span>
                  <input id="passwordInput" v-model="password" :type="showPassword ? 'text' : 'password'" required placeholder="••••••••••••" class="w-full bg-[#1e2433] text-white font-body-md text-body-md rounded-xl pl-11 pr-12 py-3 placeholder:text-slate-500 border border-slate-700/80 focus:border-[#00f2fe] focus:outline-none focus:ring-2 focus:ring-[#00f2fe]/20 transition-all duration-200 shadow-inner" />
                  <button type="button" @click="showPassword = !showPassword" aria-label="Lihat kata sandi" class="absolute right-space-md text-[#94a3b8] hover:text-white transition-colors flex items-center justify-center p-1">
                    <span class="material-symbols-outlined text-[20px]">{{ showPassword ? 'visibility_off' : 'visibility' }}</span>
                  </button>
                </div>
              </div>

              <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-space-sm cursor-pointer select-none">
                  <input v-model="rememberMe" class="w-4 h-4 rounded accent-[#00f2fe] bg-[#1e2433] border-slate-700 cursor-pointer" id="rememberCheckbox" type="checkbox" />
                  <span class="font-label-md text-label-md text-[#cbd5e1]">Ingat sesi saya selama 30 hari</span>
                </label>
              </div>

              <button :disabled="isLoading" class="w-full relative group mt-space-xs py-3 px-space-lg rounded-xl bg-gradient-to-r from-[#00f2fe] via-[#00dce6] to-[#4edea3] text-[#0a0e17] font-headline-sm text-headline-sm font-bold flex items-center justify-center gap-space-xs tracking-wide shadow-[0_4px_24px_rgba(0,242,254,0.35)] hover:opacity-95 active:scale-[0.99] transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed" id="submitAuthBtn" type="submit">
                <span>{{ isLoading ? 'Memverifikasi...' : 'Masuk Sekarang' }}</span>
                <span class="material-symbols-outlined text-[22px] group-hover:translate-x-1 transition-transform">{{ isLoading ? 'progress_activity' : 'arrow_forward' }}</span>
              </button>
            </form>

            <div class="pt-space-xs text-center border-t border-white/5">
              <p class="font-body-md text-body-md text-[#cbd5e1]">
                Belum punya akun asetlab?
                <router-link to="/register" class="text-[#00f2fe] font-label-lg text-label-lg hover:underline ml-1 font-semibold">
                  Daftar Sekarang
                </router-link>
              </p>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer class="relative z-20 w-full px-gutter-mobile lg:px-gutter py-space-lg border-t border-white/5 bg-[#0a0e17]">
      <div class="w-full max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-left">
        <p class="text-[#94a3b8] font-label-sm text-label-sm">© 2026 asetlab.id. Seluruh hak cipta dilindungi.</p>
        <div class="flex items-center gap-space-lg">
          <router-link class="text-[#94a3b8] hover:text-white transition-colors font-label-sm text-label-sm" to="/produk">Katalog Produk</router-link>
          <router-link class="text-[#94a3b8] hover:text-white transition-colors font-label-sm text-label-sm" to="/portofolio">Portofolio</router-link>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import BrandLogo from '@/components/BrandLogo.vue';
import { useAuth } from '@/stores/auth';
import { syncWithRemoteDatabase } from '@/data/mockData';

const router = useRouter();
const route = useRoute();
const { login } = useAuth();

const email = ref('');
const password = ref('');
const rememberMe = ref(false);
const showPassword = ref(false);
const isLoading = ref(false);
const errorMessage = ref('');

async function handleLogin() {
  errorMessage.value = '';
  isLoading.value = true;
  try {
    const res = await login(email.value.trim(), password.value, rememberMe.value);
    await syncWithRemoteDatabase();

    const redirectTarget = typeof route.query.redirect === 'string' ? route.query.redirect : '';
    if (redirectTarget) {
      router.push(redirectTarget);
    } else if (res.user?.role === 'admin') {
      router.push('/admin');
    } else {
      router.push('/akun');
    }
  } catch (err) {
    errorMessage.value = err?.message || 'Gagal masuk. Periksa kembali email dan kata sandi Anda.';
  } finally {
    isLoading.value = false;
  }
}
</script>
