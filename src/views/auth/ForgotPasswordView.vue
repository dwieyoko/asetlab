<template>
  <div class="bg-[#0a0e17] font-body-md text-[#dfe2ef] antialiased min-h-screen flex flex-col justify-between relative overflow-x-hidden">
    <div class="pointer-events-none fixed inset-0 z-0 flex items-center justify-center">
      <div class="absolute -top-32 -left-32 w-[650px] h-[650px] rounded-full bg-[#00f2fe]/10 blur-[150px]"></div>
      <div class="absolute top-1/3 -right-24 w-[600px] h-[600px] rounded-full bg-[#10b981]/10 blur-[160px]"></div>
    </div>

    <header class="relative z-20 w-full px-gutter-mobile lg:px-gutter py-space-md border-b border-white/5">
      <div class="w-full max-w-7xl mx-auto flex items-center justify-between gap-space-md">
        <router-link to="/login" class="inline-flex items-center gap-space-xs text-[#94a3b8] hover:text-white transition-colors py-space-xs px-space-sm rounded-xl bg-[#131926]/60 border border-slate-800/80 hover:border-slate-700 font-label-md text-label-md">
          <span class="material-symbols-outlined text-[18px]">arrow_back</span>
          <span>Kembali ke Login</span>
        </router-link>
        <BrandLogo to="/" size="sm" />
      </div>
    </header>

    <main class="relative z-10 w-full flex-1 flex items-center justify-center px-gutter-mobile lg:px-gutter py-space-lg">
      <div class="w-full max-w-md rounded-xl bg-[#131926]/95 border border-[#1e293b] p-6 sm:p-8 shadow-2xl space-y-5">
        <div class="space-y-1">
          <span class="text-xs font-bold uppercase tracking-widest text-[#00f2fe]">Keamanan Akun</span>
          <h1 class="font-headline-md text-white font-extrabold">
            {{ hasToken ? 'Buat Kata Sandi Baru' : 'Lupa Kata Sandi?' }}
          </h1>
          <p class="text-xs text-[#cbd5e1] leading-relaxed">
            {{ hasToken ? 'Masukkan kata sandi baru minimal 8 karakter untuk akun asetlab.id Anda.' : 'Masukkan email akun Anda. Kami akan mengirimkan tautan aman untuk mengatur ulang kata sandi.' }}
          </p>
        </div>

        <div
          v-if="feedback.message"
          class="p-3.5 rounded-xl text-xs font-semibold border flex items-start gap-2"
          :class="feedback.type === 'error' ? 'bg-red-500/10 border-red-500/40 text-red-300' : 'bg-emerald-500/10 border-emerald-500/35 text-[#4edea3]'"
        >
          <span class="material-symbols-outlined text-[18px] shrink-0">{{ feedback.type === 'error' ? 'error' : 'check_circle' }}</span>
          <span>{{ feedback.message }}</span>
        </div>

        <!-- Mode 1: Request Reset Email -->
        <form v-if="!hasToken" @submit.prevent="submitRequest" class="space-y-4">
          <div class="space-y-1.5">
            <label class="block text-xs font-semibold text-white" for="resetEmail">Alamat Email</label>
            <input
              id="resetEmail"
              v-model="email"
              type="email"
              required
              placeholder="nama@email.com"
              class="w-full bg-[#1e2433] text-white text-sm rounded-xl px-4 py-3 border border-slate-700/80 focus:border-[#00f2fe] focus:outline-none focus:ring-2 focus:ring-[#00f2fe]/20"
            />
          </div>
          <button
            :disabled="isSubmitting"
            type="submit"
            class="w-full py-3 px-6 rounded-xl bg-gradient-to-r from-[#00f2fe] to-[#4edea3] text-[#0a0e17] font-bold text-sm hover:brightness-110 disabled:opacity-60"
          >
            {{ isSubmitting ? 'Mengirim Tautan...' : 'Kirim Tautan Reset Kata Sandi' }}
          </button>
        </form>

        <!-- Mode 2: Confirm New Password -->
        <form v-else @submit.prevent="submitReset" class="space-y-4">
          <div class="space-y-1.5">
            <label class="block text-xs font-semibold text-white" for="newPwd">Kata Sandi Baru (min. 8 karakter)</label>
            <input
              id="newPwd"
              v-model="newPassword"
              type="password"
              required
              minlength="8"
              placeholder="••••••••••••"
              class="w-full bg-[#1e2433] text-white text-sm rounded-xl px-4 py-3 border border-slate-700/80 focus:border-[#00f2fe] focus:outline-none focus:ring-2 focus:ring-[#00f2fe]/20"
            />
          </div>
          <div class="space-y-1.5">
            <label class="block text-xs font-semibold text-white" for="confirmPwd">Konfirmasi Kata Sandi Baru</label>
            <input
              id="confirmPwd"
              v-model="confirmPassword"
              type="password"
              required
              minlength="8"
              placeholder="••••••••••••"
              class="w-full bg-[#1e2433] text-white text-sm rounded-xl px-4 py-3 border border-slate-700/80 focus:border-[#00f2fe] focus:outline-none focus:ring-2 focus:ring-[#00f2fe]/20"
            />
          </div>
          <button
            :disabled="isSubmitting"
            type="submit"
            class="w-full py-3 px-6 rounded-xl bg-gradient-to-r from-[#00f2fe] to-[#4edea3] text-[#0a0e17] font-bold text-sm hover:brightness-110 disabled:opacity-60"
          >
            {{ isSubmitting ? 'Menyimpan...' : 'Simpan Kata Sandi Baru' }}
          </button>
        </form>

        <div class="pt-3 border-t border-white/5 text-center">
          <router-link to="/login" class="text-xs font-semibold text-[#00f2fe] hover:underline">
            Kembali ke halaman Masuk
          </router-link>
        </div>
      </div>
    </main>

    <footer class="relative z-20 w-full px-gutter-mobile lg:px-gutter py-space-md border-t border-white/5 bg-[#0a0e17] text-center">
      <p class="text-[#94a3b8] text-xs">© 2026 asetlab.id. Seluruh hak cipta dilindungi.</p>
    </footer>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import BrandLogo from '@/components/BrandLogo.vue';
import { AuthApi } from '@/services/api';

const route = useRoute();
const router = useRouter();

const resetToken = computed(() => (typeof route.query.token === 'string' ? route.query.token.trim() : ''));
const hasToken = computed(() => resetToken.value.length > 0);

const email = ref('');
const newPassword = ref('');
const confirmPassword = ref('');
const isSubmitting = ref(false);
const feedback = ref({ message: '', type: 'success' });

async function submitRequest() {
  feedback.value = { message: '', type: 'success' };
  isSubmitting.value = true;
  try {
    const res = await AuthApi.forgotPassword(email.value.trim());
    feedback.value = {
      message: res?.message || 'Tautan reset telah dikirim jika email terdaftar.',
      type: 'success',
    };
  } catch (err) {
    feedback.value = {
      message: err?.message || 'Gagal memproses permintaan reset.',
      type: 'error',
    };
  } finally {
    isSubmitting.value = false;
  }
}

async function submitReset() {
  feedback.value = { message: '', type: 'success' };
  if (newPassword.value !== confirmPassword.value) {
    feedback.value = { message: 'Konfirmasi kata sandi tidak cocok.', type: 'error' };
    return;
  }
  isSubmitting.value = true;
  try {
    const res = await AuthApi.resetPassword(resetToken.value, newPassword.value);
    feedback.value = {
      message: res?.message || 'Kata sandi berhasil diperbarui.',
      type: 'success',
    };
    setTimeout(() => {
      router.push('/login');
    }, 1500);
  } catch (err) {
    feedback.value = {
      message: err?.message || 'Gagal mengatur ulang kata sandi.',
      type: 'error',
    };
  } finally {
    isSubmitting.value = false;
  }
}
</script>
