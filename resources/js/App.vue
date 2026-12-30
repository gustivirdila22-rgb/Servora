
<script setup>
import { ref } from 'vue';
import {
    Menu,
    X,
    ArrowRight,
    ArrowUpRight,
    ChartNoAxesCombined,
    ClipboardList,
    Package,
    Users,
    Clock,
    ShieldCheck,
    Wrench,
    ShoppingCart,
    Truck,
    Wallet,
    CalendarCheck,
    FileText,
    Monitor,
    Smartphone,
    CheckCircle2
} from 'lucide-vue-next';

const isMenuOpen = ref(false);

const navigation = [
    { label: 'Beranda', href: '#beranda' },
    { label: 'Fitur', href: '#fitur' },
    { label: 'Cara Kerja', href: '#cara-kerja' },
    { label: 'FAQ', href: '#faq' },
];

const features = [
    {
        icon: Wrench,
        title: 'Manajemen Servis',
        description: 'Catat data servis, kelola pekerjaan mekanik, dan pantau progres pengerjaan kendaraan.',
    },
    {
        icon: Package,
        title: 'Manajemen Persediaan',
        description: 'Pantau stok sparepart, lakukan penyesuaian stok, dan ketahui ketersediaan barang.',
    },
    {
        icon: ShoppingCart,
        title: 'Pembelian Sparepart',
        description: 'Kelola transaksi pembelian, penerimaan barang, dan retur pembelian dengan lebih teratur.',
    },
    {
        icon: Truck,
        title: 'Manajemen Supplier',
        description: 'Simpan informasi supplier dan pantau transaksi serta kewajiban pembayaran.',
    },
    {
        icon: Wallet,
        title: 'Manajemen Keuangan',
        description: 'Catat transaksi keuangan dan pantau pemasukan serta pengeluaran bengkel.',
    },
    {
        icon: Users,
        title: 'Manajemen Pegawai',
        description: 'Kelola data pegawai, presensi, pengajuan izin, dan penggajian dalam satu sistem.',
    },
];

const steps = [
    {
        number: '01',
        title: 'Daftarkan Bengkel',
        description: 'Buat akun dan daftarkan informasi bengkel untuk mulai menggunakan Servora.',
    },
    {
        number: '02',
        title: 'Kelola Aktivitas Bengkel',
        description: 'Gunakan fitur yang tersedia untuk mengelola operasional bengkel sehari-hari.',
    },
    {
        number: '03',
        title: 'Pantau Pengelolaan',
        description: 'Lihat informasi dan aktivitas bengkel melalui sistem yang terintegrasi.',
    },
];

const faqs = [
    {
        question: 'Apa itu Servora?',
        answer: 'Servora merupakan aplikasi manajemen bengkel berbasis web dan mobile yang membantu pengelolaan aktivitas operasional bengkel dalam satu sistem.',
    },
    {
        question: 'Siapa saja yang dapat menggunakan Servora?',
        answer: 'Servora dapat digunakan oleh pemilik bengkel dan pegawai sesuai dengan hak akses masing-masing.',
    },
    {
        question: 'Apakah Servora dapat digunakan oleh lebih dari satu bengkel?',
        answer: 'Ya. Servora dirancang untuk digunakan oleh beberapa bengkel dengan pengelolaan data yang terpisah pada setiap bengkel.',
    },
    {
        question: 'Apakah pelanggan dapat memantau progres servis?',
        answer: 'Ya. Pelanggan dapat menggunakan fitur Pantau Progres untuk melihat perkembangan pengerjaan kendaraan tanpa harus masuk ke akun bengkel.',
    },
];
</script>

<template>
    <div class="min-h-screen bg-[#F8FAF8] text-[#172B24]">
        <header class="sticky top-0 z-50 border-b border-[#E8EEE9] bg-white/90 backdrop-blur-lg">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-10">
                <a href="#beranda" class="flex items-center gap-2.5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#176B50] text-white">
                        <Wrench :size="21" />
                    </div>
                    <span class="text-2xl font-bold tracking-tight">
                        servora<span class="text-[#238A65]">.</span>
                    </span>
                </a>

                <div class="hidden items-center gap-9 md:flex">
                    <a
                        v-for="item in navigation"
                        :key="item.label"
                        :href="item.href"
                        class="text-sm font-medium text-[#64756D] transition hover:text-[#176B50]"
                    >
                        {{ item.label }}
                    </a>
                </div>

                <div class="hidden items-center gap-3 md:flex">
                    <a href="/login" class="px-4 py-2.5 text-sm font-semibold text-[#176B50] hover:text-[#0F513C]">
                        Masuk
                    </a>
                    <a href="/register" class="flex items-center gap-2 rounded-xl bg-[#176B50] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#10543D]">
                        Daftarkan Bengkel
                        <ArrowUpRight :size="16" />
                    </a>
                </div>

                <button
                    @click="isMenuOpen = !isMenuOpen"
                    class="rounded-lg p-2 text-[#176B50] md:hidden"
                    aria-label="Buka menu"
                >
                    <X v-if="isMenuOpen" :size="24" />
                    <Menu v-else :size="24" />
                </button>
            </nav>

            <div v-if="isMenuOpen" class="border-t border-[#E8EEE9] bg-white px-6 py-5 md:hidden">
                <div class="flex flex-col gap-4">
                    <a
                        v-for="item in navigation"
                        :key="item.label"
                        :href="item.href"
                        @click="isMenuOpen = false"
                        class="text-sm font-medium text-[#64756D]"
                    >
                        {{ item.label }}
                    </a>
                    <a href="/login" class="text-sm font-semibold text-[#176B50]">Masuk</a>
                    <a href="/register" class="rounded-xl bg-[#176B50] px-5 py-3 text-center text-sm font-semibold text-white">
                        Daftarkan Bengkel
                    </a>
                </div>
            </div>
        </header>

        <main>
            <section id="beranda" class="overflow-hidden px-6 pb-20 pt-16 lg:px-10 lg:pb-28 lg:pt-24">
                <div class="mx-auto grid max-w-7xl items-center gap-16 lg:grid-cols-2">
                    <div>
                        <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-[#D7E9DF] bg-[#EDF6F0] px-4 py-2 text-xs font-semibold text-[#176B50]">
                            <span class="h-2 w-2 rounded-full bg-[#29966B]"></span>
                            Sistem Manajemen Bengkel Terintegrasi
                        </div>

                        <h1 class="max-w-2xl text-4xl font-bold leading-[1.16] tracking-tight text-[#172B24] sm:text-5xl lg:text-[58px]">
                            Kelola Bengkel Lebih Mudah,
                            <span class="text-[#238A65]">Bisnis Lebih Terarah.</span>
                        </h1>

                        <p class="mt-7 max-w-xl text-base leading-8 text-[#718078] lg:text-lg">
                            Satu aplikasi untuk mengelola aktivitas bengkel, mulai dari servis kendaraan, persediaan sparepart, pembelian, hingga pengelolaan pegawai.
                        </p>

                        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                            <a href="/register" class="flex items-center justify-center gap-2 rounded-xl bg-[#176B50] px-6 py-4 text-sm font-semibold text-white shadow-lg shadow-[#176B50]/15 transition hover:-translate-y-0.5 hover:bg-[#10543D]">
                                Mulai Kelola Bengkel
                                <ArrowRight :size="17" />
                            </a>

                            <a href="/pantau-progres" class="flex items-center justify-center gap-2 rounded-xl border border-[#DCE7DF] bg-white px-6 py-4 text-sm font-semibold text-[#176B50] transition hover:border-[#176B50]">
                                <ClipboardList :size="17" />
                                Pantau Progres Servis
                            </a>
                        </div>

                        <div class="mt-10 flex flex-wrap items-center gap-x-7 gap-y-4 border-t border-[#E7EDE8] pt-7">
                            <div class="flex items-center gap-2 text-sm text-[#64756D]">
                                <ShieldCheck :size="18" class="text-[#238A65]" />
                                Data bengkel terpisah
                            </div>
                            <div class="flex items-center gap-2 text-sm text-[#64756D]">
                                <ChartNoAxesCombined :size="18" class="text-[#238A65]" />
                                Pengelolaan terintegrasi
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute -right-10 -top-10 h-72 w-72 rounded-full bg-[#DCEFE3] blur-3xl"></div>
                        <div class="absolute -bottom-10 -left-10 h-64 w-64 rounded-full bg-[#E5F1E8] blur-3xl"></div>

                        <div class="relative rounded-3xl border border-[#E5ECE6] bg-white p-5 shadow-2xl shadow-[#1A4834]/10 sm:p-7">
                            <div class="flex items-center justify-between border-b border-[#EDF1ED] pb-5">
                                <div>
                                    <p class="text-xs font-medium text-[#8A9890]">OVERVIEW</p>
                                    <h3 class="mt-1 text-lg font-bold">Dashboard Bengkel</h3>
                                </div>
                                <div class="rounded-xl bg-[#EDF6F0] p-2.5 text-[#176B50]">
                                    <ChartNoAxesCombined :size="21" />
                                </div>
                            </div>

                            <div class="mt-6 grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-[#F6F9F6] p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-[#7C8B82]">Total Servis</span>
                                        <Wrench :size="16" class="text-[#238A65]" />
                                    </div>
                                    <p class="mt-3 text-2xl font-bold">128</p>
                                    <p class="mt-1 text-xs text-[#8A9890]">Contoh data</p>
                                </div>

                                <div class="rounded-2xl bg-[#F6F9F6] p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-[#7C8B82]">Persediaan</span>
                                        <Package :size="16" class="text-[#238A65]" />
                                    </div>
                                    <p class="mt-3 text-2xl font-bold">256</p>
                                    <p class="mt-1 text-xs text-[#8A9890]">Contoh data</p>
                                </div>

                                <div class="rounded-2xl bg-[#F6F9F6] p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-[#7C8B82]">Pegawai</span>
                                        <Users :size="16" class="text-[#238A65]" />
                                    </div>
                                    <p class="mt-3 text-2xl font-bold">12</p>
                                    <p class="mt-1 text-xs text-[#8A9890]">Contoh data</p>
                                </div>

                                <div class="rounded-2xl bg-[#F6F9F6] p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-[#7C8B82]">Antrean</span>
                                        <Clock :size="16" class="text-[#238A65]" />
                                    </div>
                                    <p class="mt-3 text-2xl font-bold">05</p>
                                    <p class="mt-1 text-xs text-[#8A9890]">Contoh data</p>
                                </div>
                            </div>

                            <div class="mt-5 rounded-2xl border border-[#E9EFEA] p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold">Aktivitas Servis</p>
                                        <p class="mt-1 text-xs text-[#8A9890]">Ilustrasi pemantauan pekerjaan</p>
                                    </div>
                                    <span class="rounded-full bg-[#EDF6F0] px-3 py-1 text-xs font-semibold text-[#238A65]">Aktif</span>
                                </div>

                                <div class="mt-5 flex h-24 items-end gap-3">
                                    <div
                                        v-for="(height, index) in [35, 55, 42, 75, 58, 90, 68]"
                                        :key="index"
                                        class="flex-1 rounded-t-md bg-[#B9DDC8]"
                                        :style="{ height: `${height}%` }"
                                    ></div>
                                </div>
                                <div class="mt-2 flex justify-between text-[10px] text-[#9AA69F]">
                                    <span>Sen</span>
                                    <span>Sel</span>
                                    <span>Rab</span>
                                    <span>Kam</span>
                                    <span>Jum</span>
                                    <span>Sab</span>
                                    <span>Min</span>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -bottom-6 -left-5 hidden rounded-2xl border border-[#E5ECE6] bg-white p-4 shadow-xl sm:block">
                            <div class="flex items-center gap-3">
                                <div class="rounded-xl bg-[#EDF6F0] p-2.5 text-[#238A65]">
                                    <ShieldCheck :size="21" />
                                </div>
                                <div>
                                    <p class="text-xs text-[#8A9890]">Sistem Terintegrasi</p>
                                    <p class="text-sm font-bold">Satu Pengelolaan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="fitur" class="border-y border-[#E8EEE9] bg-white px-6 py-20 lg:px-10 lg:py-28">
                <div class="mx-auto max-w-7xl">
                    <div class="mx-auto max-w-2xl text-center">
                        <span class="text-sm font-bold uppercase tracking-[0.18em] text-[#238A65]">
                            Fitur Servora
                        </span>
                        <h2 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">
                            Semua Kebutuhan Bengkel dalam Satu Sistem
                        </h2>
                        <p class="mt-5 text-base leading-8 text-[#718078]">
                            Kelola berbagai aktivitas operasional bengkel dengan fitur yang saling terintegrasi dan mudah digunakan.
                        </p>
                    </div>

                    <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="feature in features"
                            :key="feature.title"
                            class="group rounded-2xl border border-[#E8EEE9] bg-[#FBFCFB] p-7 transition duration-300 hover:-translate-y-1 hover:border-[#B9D9C6] hover:shadow-xl hover:shadow-[#176B50]/5"
                        >
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EDF6F0] text-[#176B50] transition group-hover:bg-[#176B50] group-hover:text-white">
                                <component :is="feature.icon" :size="23" />
                            </div>
                            <h3 class="mt-6 text-lg font-bold">{{ feature.title }}</h3>
                            <p class="mt-3 text-sm leading-7 text-[#718078]">
                                {{ feature.description }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="cara-kerja" class="px-6 py-20 lg:px-10 lg:py-28">
                <div class="mx-auto max-w-7xl">
                    <div class="grid items-start gap-12 lg:grid-cols-2 lg:gap-20">
                        <div>
                            <span class="text-sm font-bold uppercase tracking-[0.18em] text-[#238A65]">
                                Cara Kerja
                            </span>
                            <h2 class="mt-4 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                                Mulai Kelola Bengkel dengan Lebih Teratur
                            </h2>
                            <p class="mt-5 max-w-lg text-base leading-8 text-[#718078]">
                                Servora membantu proses pengelolaan bengkel melalui langkah sederhana, dari pendaftaran hingga pemantauan aktivitas operasional.
                            </p>

                            <div class="mt-8 flex flex-wrap gap-3">
                                <div class="flex items-center gap-2 rounded-xl border border-[#E2EAE3] bg-white px-4 py-3 text-sm font-semibold text-[#176B50]">
                                    <Monitor :size="18" />
                                    Berbasis Web
                                </div>
                                <div class="flex items-center gap-2 rounded-xl border border-[#E2EAE3] bg-white px-4 py-3 text-sm font-semibold text-[#176B50]">
                                    <Smartphone :size="18" />
                                    Berbasis Mobile
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5">
                            <div
                                v-for="step in steps"
                                :key="step.number"
                                class="flex gap-5 rounded-2xl border border-[#E5ECE6] bg-white p-6"
                            >
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EDF6F0] text-sm font-bold text-[#176B50]">
                                    {{ step.number }}
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold">{{ step.title }}</h3>
                                    <p class="mt-2 text-sm leading-7 text-[#718078]">
                                        {{ step.description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-[#176B50] px-6 py-20 text-white lg:px-10 lg:py-24">
                <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 md:flex-row md:items-center">
                    <div class="max-w-2xl">
                        <span class="text-sm font-semibold uppercase tracking-[0.18em] text-[#B9DDC8]">
                            Mulai Bersama Servora
                        </span>
                        <h2 class="mt-4 text-3xl font-bold leading-tight sm:text-4xl">
                            Saatnya Kelola Bengkel dengan Lebih Terarah.
                        </h2>
                        <p class="mt-5 text-base leading-8 text-white/75">
                            Satukan pengelolaan aktivitas bengkel dalam satu aplikasi yang mudah diakses.
                        </p>
                    </div>

                    <a href="/register" class="inline-flex shrink-0 items-center gap-3 rounded-xl bg-white px-6 py-4 text-sm font-bold text-[#176B50] transition hover:-translate-y-1 hover:bg-[#EDF6F0]">
                        Daftarkan Bengkel
                        <ArrowUpRight :size="18" />
                    </a>
                </div>
            </section>

            <section id="faq" class="bg-white px-6 py-20 lg:px-10 lg:py-28">
                <div class="mx-auto max-w-3xl">
                    <div class="text-center">
                        <span class="text-sm font-bold uppercase tracking-[0.18em] text-[#238A65]">
                            FAQ
                        </span>
                        <h2 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">
                            Pertanyaan yang Sering Diajukan
                        </h2>
                        <p class="mt-5 text-base leading-8 text-[#718078]">
                            Temukan informasi lebih lanjut tentang penggunaan Servora.
                        </p>
                    </div>

                    <div class="mt-12 space-y-4">
                        <details
                            v-for="faq in faqs"
                            :key="faq.question"
                            class="group rounded-2xl border border-[#E5ECE6] bg-[#FBFCFB] p-6"
                        >
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-left font-semibold">
                                {{ faq.question }}
                                <span class="text-xl text-[#238A65] transition group-open:rotate-45">+</span>
                            </summary>
                            <p class="mt-4 pr-6 text-sm leading-7 text-[#718078]">
                                {{ faq.answer }}
                            </p>
                        </details>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-[#E8EEE9] bg-[#F8FAF8] px-6 py-10 lg:px-10">
            <div class="mx-auto flex max-w-7xl flex-col justify-between gap-8 sm:flex-row sm:items-center">
                <div>
                    <a href="#beranda" class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#176B50] text-white">
                            <Wrench :size="19" />
                        </div>
                        <span class="text-xl font-bold tracking-tight">
                            servora<span class="text-[#238A65]">.</span>
                        </span>
                    </a>
                    <p class="mt-3 text-sm text-[#718078]">
                        Solusi pengelolaan bengkel dalam satu sistem.
                    </p>
                </div>

                <div class="flex flex-wrap gap-6 text-sm font-medium text-[#64756D]">
                    <a href="#beranda" class="transition hover:text-[#176B50]">Beranda</a>
                    <a href="#fitur" class="transition hover:text-[#176B50]">Fitur</a>
                    <a href="#cara-kerja" class="transition hover:text-[#176B50]">Cara Kerja</a>
                    <a href="#faq" class="transition hover:text-[#176B50]">FAQ</a>
                </div>
            </div>

            <div class="mx-auto mt-8 max-w-7xl border-t border-[#E5ECE6] pt-6 text-center text-xs text-[#8A9890] sm:text-left">
                © {{ new Date().getFullYear() }} Servora. All rights reserved.
            </div>
        </footer>
    </div>
</template>
