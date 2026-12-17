<template>
  <div class="bg-[#09090b] font-body-md text-[#e2e8f0] antialiased min-h-screen flex flex-col justify-between selection:bg-primary-container selection:text-surface-container-lowest relative overflow-x-hidden">
    <div class="pointer-events-none fixed inset-0 z-0 flex items-center justify-center overflow-hidden">
      <div class="absolute -top-40 left-1/4 w-[650px] h-[650px] rounded-full bg-cyan-500/[0.06] blur-[150px]"></div>
      <div class="absolute top-1/3 -right-20 w-[550px] h-[550px] rounded-full bg-emerald-500/[0.05] blur-[170px]"></div>
    </div>

    <header class="relative z-20 w-full px-gutter-mobile lg:px-gutter py-space-md border-b border-white/[0.06]">
      <div class="w-full max-w-7xl mx-auto flex items-center justify-between gap-space-md">
        <router-link to="/" class="inline-flex items-center gap-space-xs text-on-surface-variant hover:text-white transition-colors py-space-xs px-space-sm rounded-xl bg-[#11131a] border border-white/[0.08] hover:border-white/[0.16] font-label-md text-label-md">
          <span class="material-symbols-outlined text-[18px]">arrow_back</span>
          <span>Kembali ke Beranda</span>
        </router-link>
        <div class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#11131a] border border-emerald-500/25 text-emerald-400 text-xs font-semibold">
          <span class="material-symbols-outlined text-[16px] text-emerald-400">verified_user</span>
          <span>Pendaftaran Akun Resmi</span>
        </div>
      </div>
    </header>

    <main class="relative z-10 w-full flex-1 flex flex-col items-center justify-center px-gutter-mobile lg:px-gutter py-space-lg">
      <div class="w-full max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-space-lg lg:gap-8 items-center">
        <!-- Left Column: Honest Benefits -->
        <div class="lg:col-span-5 flex flex-col gap-6">
          <div class="flex flex-col gap-3">
            <div class="mb-1">
              <BrandLogo to="/" size="lg" />
            </div>
            <h1 class="font-headline text-3xl sm:text-4xl font-extrabold text-white leading-tight tracking-tight">
              Simpan Seluruh <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#00f2fe] to-[#10b981]">Lisensi &amp; Unduhan</span> Anda
            </h1>
            <p class="text-slate-300 text-base leading-relaxed">
              Buat akun gratis untuk mengakses Library Produk Digital, riwayat transaksi, dan mengklaim otomatis pembelian guest Anda dengan email yang sama.
            </p>
          </div>

          <div class="flex flex-col gap-3">
            <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#11131a] border border-white/[0.08]">
              <div class="w-9 h-9 rounded-xl bg-primary-container/10 border border-primary-container/25 flex items-center justify-center shrink-0 text-primary-container">
                <span class="material-symbols-outlined text-[19px]">folder_zip</span>
              </div>
              <div>
                <p class="text-sm font-bold text-white">Library Produk Terpusat</p>
                <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">Unduh ulang file aset dan salin license key kapan pun dibutuhkan.</p>
              </div>
            </div>
            <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#11131a] border border-white/[0.08]">
              <div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/25 flex items-center justify-center shrink-0 text-emerald-400">
                <span class="material-symbols-outlined text-[19px]">receipt_long</span>
              </div>
              <div>
                <p class="text-sm font-bold text-white">Riwayat Invoice Otomatis</p>
                <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">Seluruh pembelian dengan email yang sama otomatis terhubung ke akun Anda.</p>
              </div>
            </div>
            <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#11131a] border border-white/[0.08]">
              <div class="w-9 h-9 rounded-xl bg-primary-container/10 border border-primary-container/25 flex items-center justify-center shrink-0 text-primary-container">
                <span class="material-symbols-outlined text-[19px]">bolt</span>
              </div>
              <div>
                <p class="text-sm font-bold text-white">Checkout Lebih Cepat</p>
                <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">Data nama, email, dan WhatsApp terisi otomatis saat checkout berikutnya.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Registration Form -->
        <div class="lg:col-span-7">
          <div class="relative rounded-xl bg-[#11131a] border border-white/[0.08] p-6 sm:p-8 lg:p-10 shadow-[0_10px_40px_rgba(0,0,0,0.6)]">
            <div class="flex flex-col gap-2 mb-6">
              <div class="flex items-center gap-1.5 text-[#10b981] text-xs font-semibold uppercase tracking-wider">
                <span class="material-symbols-outlined text-[16px]">app_registration</span>
                <span>Pendaftaran Akun Baru</span>
              </div>
              <h2 class="font-headline text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Buat Akun asetlab.id
              </h2>
              <p class="text-slate-300 text-sm">
                Gunakan email yang sama jika sebelumnya Anda sudah pernah berbelanja sebagai guest.
              </p>
            </div>

            <form @submit.prevent="handleRegister" class="flex flex-col gap-space-md">
              <div v-if="errorMessage" class="p-3.5 rounded-xl bg-red-500/10 border border-red-500/40 text-red-300 text-xs flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[18px] text-red-400 shrink-0">error</span>
                <span>{{ errorMessage }}</span>
              </div>

              <div class="flex flex-col gap-1.5">
                <label class="flex items-center justify-between text-xs font-semibold text-slate-200" for="fullName">
                  <span>Nama Lengkap</span>
                  <span class="text-[#10b981] font-normal">Wajib diisi</span>
                </label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-[18px] pointer-events-none">person</span>
                  <input v-model="form.name" class="w-full py-2.5 pl-10 pr-4 rounded-xl bg-[#161822] border border-white/[0.08] text-white placeholder:text-slate-500 text-sm shadow-inner focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all" id="fullName" placeholder="Nama lengkap Anda" required type="text" />
                </div>
              </div>

              <div class="flex flex-col gap-1.5">
                <label class="flex items-center justify-between text-xs font-semibold text-slate-200" for="emailInput">
                  <span>Alamat Email</span>
                  <span class="text-slate-400 font-normal">Konfirmasi lisensi dikirim ke sini</span>
                </label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-[18px] pointer-events-none">mail</span>
                  <input v-model="form.email" class="w-full py-2.5 pl-10 pr-4 rounded-xl bg-[#161822] border border-white/[0.08] text-white placeholder:text-slate-500 text-sm shadow-inner focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all" id="emailInput" placeholder="nama@email.com" required type="email" />
                </div>
              </div>

              <div class="flex flex-col gap-1.5">
                <label class="flex items-center justify-between text-xs font-semibold text-slate-200" for="whatsappInput">
                  <span>Nomor WhatsApp</span>
                  <span class="text-slate-400 font-normal">Opsional untuk koordinasi cepat</span>
                </label>
                <div class="flex items-center gap-2">
                  <div class="flex items-center justify-center gap-1 px-3 py-2.5 rounded-xl bg-[#161822] border border-white/[0.08] text-white text-xs font-bold shrink-0">
                    <span>+62</span>
                  </div>
                  <div class="relative flex items-center w-full">
                    <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-[18px] pointer-events-none">chat</span>
                    <input v-model="form.whatsapp" class="w-full py-2.5 pl-10 pr-4 rounded-xl bg-[#161822] border border-white/[0.08] text-white placeholder:text-slate-500 text-sm shadow-inner focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all" id="whatsappInput" placeholder="81234567890" required type="tel" />
                  </div>
                </div>
              </div>

              <div class="flex flex-col gap-1.5">
                <label class="flex items-center justify-between text-xs font-semibold text-slate-200" for="passwordInput">
                  <span>Kata Sandi</span>
                  <span id="passwordFeedback" :class="strengthInfo.textClass">{{ strengthInfo.label }}</span>
                </label>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-[18px] pointer-events-none">lock</span>
                  <input id="passwordInput" v-model="form.password" :type="showPassword ? 'text' : 'password'" required minlength="8" placeholder="Minimal 8 karakter" class="w-full py-2.5 pl-10 pr-10 rounded-xl bg-[#161822] border border-white/[0.08] text-white placeholder:text-slate-500 text-sm shadow-inner focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 transition-all font-mono" />
                  <button type="button" @click="showPassword = !showPassword" class="absolute right-3.5 text-slate-400 hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-[18px]">{{ showPassword ? 'visibility_off' : 'visibility' }}</span>
                  </button>
                </div>
                <div class="w-full bg-[#161822] h-1.5 rounded-full overflow-hidden mt-1 border border-white/[0.05]">
                  <div id="strengthBar" :style="{ width: strengthInfo.width }" :class="strengthInfo.barClass"></div>
                </div>
              </div>

              <label class="flex items-start gap-2.5 cursor-pointer mt-1">
                <input id="termsCheck" v-model="form.agreeTerms" type="checkbox" required class="w-4 h-4 rounded bg-[#161822] border-white/20 text-primary-container focus:ring-primary-container focus:ring-offset-0 transition-colors cursor-pointer" />
                <span class="text-xs text-slate-300 leading-relaxed">
                  Saya menyetujui ketentuan penggunaan lisensi produk digital asetlab.id dan memastikan data yang diisikan sudah benar.
                </span>
              </label>

              <button :disabled="isSubmitting" class="w-full py-3.5 px-6 rounded-xl btn-studio-primary font-headline font-bold text-sm sm:text-base flex items-center justify-center gap-2 mt-2 disabled:opacity-60 disabled:cursor-not-allowed" id="submitBtn" type="submit">
                <span>{{ isSubmitting ? 'Mendaftarkan Akun...' : 'Buat Akun Sekarang' }}</span>
                <span class="material-symbols-outlined text-[20px]">{{ isSubmitting ? 'progress_activity' : 'arrow_forward' }}</span>
              </button>
            </form>

            <div v-if="isRegistered" class="mt-4 p-3.5 rounded-xl bg-[#10b981]/15 border border-[#10b981]/40 text-[#10b981] flex items-start gap-2.5" id="successNotice">
              <span class="material-symbols-outlined text-[20px] text-[#10b981] shrink-0">check_circle</span>
              <div class="flex flex-col">
                <span class="text-xs font-bold text-white">Pendaftaran Berhasil!</span>
                <span class="text-xs text-slate-300">Akun Anda telah aktif. Mengarahkan ke Library Akun...</span>
              </div>
            </div>

            <div class="mt-6 pt-4 border-t border-white/[0.06] flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
              <p class="text-xs text-slate-300">
                Sudah memiliki akun?
                <router-link to="/login" class="font-bold text-[#00f2fe] hover:text-[#4edea3] transition-colors underline-offset-4 hover:underline">
                  Masuk di sini →
                </router-link>
              </p>
              <div class="flex items-center gap-1 text-slate-400 text-xs">
                <span class="material-symbols-outlined text-[14px] text-[#10b981]">lock</span>
                <span>Password di-hash BCrypt</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer class="relative z-20 w-full px-gutter-mobile lg:px-gutter py-6 border-t border-white/[0.04]">
      <div class="w-full max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
        <p class="text-slate-400 text-xs">© 2026 asetlab.id. Seluruh hak cipta dilindungi.</p>
        <div class="flex items-center gap-6">
          <router-link class="text-slate-400 hover:text-[#00f2fe] transition-colors text-xs" to="/produk">Katalog Produk</router-link>
          <router-link class="text-slate-400 hover:text-[#00f2fe] transition-colors text-xs" to="/portofolio">Portofolio</router-link>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import BrandLogo from '@/components/BrandLogo.vue';
import { useAuth } from '@/stores/auth';

const router = useRouter();
const { register } = useAuth();

const form = ref({
  name: '',
  email: '',
  whatsapp: '',
  password: '',
  agreeTerms: false
});

const showPassword = ref(false);
const isSubmitting = ref(false);
const isRegistered = ref(false);
const errorMessage = ref('');

const strengthInfo = computed(() => {
  const val = form.value.password;
  if (!val || val.length === 0) {
    return {
      width: '0%',
      barClass: 'h-full transition-all duration-300',
      label: 'Kekuatan Sandi: Belum diisi',
      textClass: 'text-xs text-slate-400 font-normal'
    };
  } else if (val.length < 8) {
    return {
      width: '25%',
      barClass: 'h-full bg-red-500 transition-all duration-300',
      label: 'Lemah (min. 8 karakter)',
      textClass: 'text-xs text-red-400 font-semibold'
    };
  } else if (val.length < 10) {
    return {
      width: '60%',
      barClass: 'h-full bg-[#00f2fe] transition-all duration-300',
      label: 'Sedang',
      textClass: 'text-xs text-[#00f2fe] font-semibold'
    };
  } else {
    return {
      width: '100%',
      barClass: 'h-full bg-[#10b981] transition-all duration-300',
      label: 'Kuat ✓',
      textClass: 'text-xs text-[#10b981] font-semibold'
    };
  }
});

async function handleRegister() {
  errorMessage.value = '';

  if (!form.value.agreeTerms) {
    errorMessage.value = 'Harap menyetujui ketentuan penggunaan produk digital.';
    return;
  }

  if (form.value.password.length < 8) {
    errorMessage.value = 'Kata sandi minimal 8 karakter.';
    return;
  }

  isSubmitting.value = true;
  try {
    const cleanWa = form.value.whatsapp.replace(/[^0-9]/g, '').replace(/^0/, '');
    await register({
      name: form.value.name.trim(),
      email: form.value.email.trim(),
      whatsapp: cleanWa ? `62${cleanWa}` : '',
      password: form.value.password,
    });
    isRegistered.value = true;
    setTimeout(() => {
      router.push('/akun');
    }, 900);
  } catch (err) {
    errorMessage.value = err?.message || 'Pendaftaran gagal. Silakan coba lagi.';
  } finally {
    isSubmitting.value = false;
  }
}
</script>
