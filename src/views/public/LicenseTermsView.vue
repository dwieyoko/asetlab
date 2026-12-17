<template>
  <div class="w-full relative pb-20">
    <div class="pointer-events-none absolute top-10 left-1/4 w-[480px] h-[280px] bg-primary-container/10 rounded-full blur-[140px] -z-10"></div>

    <div class="max-w-5xl mx-auto px-margin-mobile md:px-margin pt-10 space-y-10">
      <!-- Header -->
      <div class="space-y-3">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-xl bg-surface-container-high border border-outline-variant/30 text-secondary text-xs font-bold">
          <span class="material-symbols-outlined text-[16px]">verified_user</span>
          <span>Ketentuan Resmi Produk Digital</span>
        </div>
        <h1 class="font-headline-lg text-primary font-extrabold">Ketentuan Lisensi &amp; Garansi AsetLab</h1>
        <p class="text-sm text-on-surface-variant max-w-3xl leading-relaxed">
          Setiap pembelian produk digital di asetlab.id dilengkapi dengan License Key unik yang diterbitkan otomatis. Dokumen ini menjelaskan hak penggunaan komersial, batasan distribusi ulang, dan kebijakan garansi teknis kami.
        </p>
      </div>

      <!-- License Tiers Grid -->
      <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div
          v-for="tier in licenseTiers"
          :key="tier.name"
          class="rounded-xl bg-surface-container-low border border-outline-variant/30 p-6 space-y-4"
        >
          <div class="flex items-start justify-between gap-3">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-primary-container">{{ tier.badge }}</span>
              <h2 class="font-headline-sm text-primary font-bold mt-0.5">{{ tier.name }}</h2>
            </div>
            <span class="material-symbols-outlined text-secondary text-[22px]">{{ tier.icon }}</span>
          </div>
          <p class="text-xs text-on-surface-variant leading-relaxed">{{ tier.summary }}</p>
          <ul class="space-y-2 text-xs text-on-surface">
            <li v-for="point in tier.points" :key="point" class="flex items-start gap-2">
              <span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
              <span>{{ point }}</span>
            </li>
          </ul>
        </div>
      </section>

      <!-- Allowed vs Prohibited -->
      <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-xl bg-secondary/5 border border-secondary/30 p-6 space-y-3">
          <h3 class="font-headline-sm text-secondary font-bold flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            Yang Diperbolehkan
          </h3>
          <ul class="space-y-2 text-xs text-on-surface leading-relaxed">
            <li>• Memodifikasi kode, komponen, warna, dan aset sesuai kebutuhan brand atau proyek Anda.</li>
            <li>• Menggunakan aset untuk website, aplikasi SaaS, atau produk akhir milik pribadi/klien sesuai cakupan lisensi.</li>
            <li>• Mengunduh ulang file hingga batas kuota 15x melalui halaman Invoice atau Library Akun (`/akun`).</li>
          </ul>
        </div>

        <div class="rounded-xl bg-error-container/15 border border-error/30 p-6 space-y-3">
          <h3 class="font-headline-sm text-error font-bold flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">block</span>
            Yang Tidak Diperbolehkan
          </h3>
          <ul class="space-y-2 text-xs text-on-surface leading-relaxed">
            <li>• Menjual ulang, membagikan secara gratis, atau mengunggah ulang file mentah ke marketplace/repositori publik.</li>
            <li>• Membagikan License Key atau link unduhan privat kepada pihak ketiga di luar tim/lisensi yang dibeli.</li>
            <li>• Mengklaim hak cipta asli atas template/design system mentah sebelum dikustomisasi menjadi produk akhir.</li>
          </ul>
        </div>
      </section>

      <!-- Warranty & Refund Policy -->
      <section class="rounded-xl bg-surface-container-low border border-outline-variant/30 p-6 sm:p-8 space-y-4">
        <h2 class="font-headline-sm text-primary font-bold flex items-center gap-2">
          <span class="material-symbols-outlined text-primary-container text-[22px]">policy</span>
          Kebijakan Garansi Teknis &amp; Pengembalian Dana (Refund)
        </h2>
        <div class="space-y-3 text-xs sm:text-sm text-on-surface-variant leading-relaxed">
          <p>
            <strong class="text-on-surface">1. Garansi Integritas File:</strong> Apabila file yang Anda unduh mengalami kerusakan (corrupt), tidak lengkap, atau tidak sesuai deskripsi teknis produk, tim kami akan memperbaiki dan menyediakan ulang paket yang benar maksimal dalam 1x24 jam kerja.
          </p>
          <p>
            <strong class="text-on-surface">2. Kebijakan Produk Digital:</strong> Karena produk digital dapat langsung diunduh dan disalin setelah pembayaran terverifikasi lunas, transaksi yang file-nya sudah berhasil diunduh bersifat final dan tidak dapat di-refund, kecuali terdapat cacat teknis fatal pada file yang tidak dapat kami perbaiki.
          </p>
          <p>
            <strong class="text-on-surface">3. Reset Kuota Unduhan:</strong> Setiap lisensi memiliki kuota unduhan default 15x untuk menjaga keamanan server. Jika kuota Anda habis karena pembaruan versi atau perpindahan perangkat, hubungi kami melalui halaman <router-link to="/#konsultasi" class="text-primary-container hover:underline font-semibold">Bantuan / Konsultasi</router-link> dengan menyertakan nomor invoice dan License Key Anda.
          </p>
        </div>
      </section>

      <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
        <router-link
          to="/produk"
          class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary-container to-secondary text-surface-container-lowest font-bold text-sm"
        >
          <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
          Kembali ke Katalog Produk
        </router-link>
        <router-link
          to="/lacak-pesanan"
          class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary-container hover:underline"
        >
          Lacak Pesanan Sebelumnya →
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
const licenseTiers = [
  {
    name: 'Personal & Team License',
    badge: 'Penggunaan Internal',
    icon: 'person',
    summary: 'Cocok untuk produktivitas pribadi, tim internal startup, atau kebutuhan operasional perusahaan sendiri.',
    points: [
      'Digunakan oleh pemilik lisensi dan tim internal dalam satu organisasi',
      'Bebas kustomisasi untuk workflow internal tanpa batas waktu',
      'Termasuk pembaruan minor gratis',
    ],
  },
  {
    name: 'Commercial Single Project',
    badge: '1 Proyek Komersial',
    icon: 'deployed_code',
    summary: 'Untuk freelancer atau developer yang membangun 1 produk komersial atau 1 proyek klien.',
    points: [
      'Berlaku untuk 1 domain/aplikasi produksi milik sendiri atau 1 klien',
      'Produk akhir dapat dimonetisasi (SaaS, toko online, web bisnis)',
      'Bebas royalti setelah pembelian sekali bayar',
    ],
  },
  {
    name: 'Commercial Agency License',
    badge: 'Multi Proyek Klien',
    icon: 'groups',
    summary: 'Dirancang untuk studio desain, agensi web, atau tim developer yang menangani banyak klien.',
    points: [
      'Dapat digunakan untuk proyek klien yang tidak terbatas jumlahnya',
      'Mendukung kolaborasi dalam tim studio/agensi yang sama',
      'Prioritas dukungan teknis terkait integrasi aset',
    ],
  },
  {
    name: 'Studio Unlimited License',
    badge: 'Skala Enterprise',
    icon: 'workspace_premium',
    summary: 'Lisensi menyeluruh untuk organisasi besar atau multi-tim dengan kebutuhan produk berskala luas.',
    points: [
      'Cakupan penggunaan penuh lintas divisi & produk perusahaan',
      'Akses penuh seluruh token, source code, dan dokumentasi',
      'Berlaku seumur hidup untuk versi yang dibeli beserta pembaruannya',
    ],
  },
];
</script>
