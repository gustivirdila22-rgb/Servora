
<script setup>
import { ref } from 'vue';
import {
    Mail,
    LockKeyhole,
    Eye,
    EyeOff,
    ArrowRight,
    CarFront,
    Package,
    Settings
} from 'lucide-vue-next';

const showPassword = ref(false);
const isLoading = ref(false);
const errorMessage = ref('');

const form = ref({
    email: '',
    password: ''
});

async function submitForm() {
    errorMessage.value = '';
    isLoading.value = true;

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        const response = await fetch('/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(form.value)
        });

        const result = await response.json();

        if (!response.ok) {
            errorMessage.value = result.message || 'Email atau password salah.';
            return;
        }

        window.location.href = result.redirect;

    } catch (error) {
        errorMessage.value = 'Tidak dapat terhubung ke server.';
    } finally {
        isLoading.value = false;
    }
}
</script>

<template>
    <main class="min-h-screen bg-[#f5f5f3] flex items-center justify-center p-4 md:p-8">
        <div class="w-full max-w-[1020px] min-h-[650px] bg-white rounded-xl shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-2">

            <section class="bg-[#263e32] text-white p-8 md:p-10 flex flex-col justify-between min-h-[420px]">
                <h1 class="text-3xl font-bold tracking-tight">SERVORA</h1>

                <div class="max-w-[390px] mx-auto w-full py-10 md:py-0">
                    <h2 class="text-3xl md:text-[40px] leading-tight font-bold">
                        Kelola bengkel jadi
                        <span class="text-[#b5c9a9]">lebih mudah.</span>
                    </h2>

                    <p class="mt-7 text-[#b5c4b9] font-semibold text-base leading-6">
                        Kelola seluruh operasional bengkel dalam satu aplikasi. Mulai dari layanan servis, pengelolaan stok sparepart, pembelian, hingga keuangan dan penggajian.
                    </p>

                    <div class="mt-12 space-y-6">
                        <div class="flex items-center gap-3">
                            <div class="bg-[#496353] p-2.5 rounded-xl">
                                <CarFront :size="25" />
                            </div>
                            <div>
                                <h3 class="font-bold text-lg">Manajemen Servis</h3>
                                <p class="text-sm text-[#aabbb0]">Mencatat servis, antrean, dan pembayaran.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="bg-[#496353] p-2.5 rounded-xl">
                                <Package :size="25" />
                            </div>
                            <div>
                                <h3 class="font-bold text-lg">Manajemen Persediaan</h3>
                                <p class="text-sm text-[#aabbb0]">Mengelola stok, pembelian, dan supplier.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="bg-[#496353] p-2.5 rounded-xl">
                                <Settings :size="25" />
                            </div>
                            <div>
                                <h3 class="font-bold text-lg">Manajemen Operasional</h3>
                                <p class="text-sm text-[#aabbb0]">Mengelola keuangan dan data pegawai.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div></div>
            </section>

            <section class="flex items-center justify-center p-8 md:p-12">
                <div class="w-full max-w-[400px]">
                    <p class="text-[#929386] font-bold text-sm">
                        SELAMAT DATANG KEMBALI
                    </p>

                    <h2 class="text-3xl font-bold text-[#111111] mt-2">
                        Masuk ke akunmu
                    </h2>

                    <p class="text-[#a3a7b0] text-lg leading-8 mt-1">
                        Masukkan email dan password untuk melanjutkan
                    </p>

                    <form class="mt-6 space-y-7" @submit.prevent="submitForm">
                        <div>
                            <label class="block font-bold text-lg mb-4">Email</label>

                            <div class="flex items-center bg-[#e8f0fc] rounded-lg px-3 h-11">
                                <Mail :size="22" class="text-[#9aa8b9] shrink-0" />

                                <input
                                    v-model="form.email"
                                    type="email"
                                    placeholder="xxx@gmail.com"
                                    class="w-full bg-transparent outline-none px-4 text-base text-[#17211c]"
                                    required
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-lg mb-4">Password</label>

                            <div class="flex items-center bg-[#e8f0fc] rounded-lg px-3 h-11">
                                <LockKeyhole :size="22" class="text-[#9aa8b9] shrink-0" />

                                <input
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    placeholder="Masukkan password"
                                    class="w-full bg-transparent outline-none px-4 text-base text-[#17211c]"
                                    required
                                />

                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="text-[#929eaa]"
                                >
                                    <Eye v-if="!showPassword" :size="21" />
                                    <EyeOff v-else :size="21" />
                                </button>
                            </div>
                        </div>

                        <p v-if="errorMessage" class="text-red-600 text-sm">
                            {{ errorMessage }}
                        </p>

                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="w-full h-[54px] bg-[#263e32] hover:bg-[#1c3026] disabled:opacity-60 text-white font-bold rounded-lg flex items-center justify-center gap-3 transition"
                        >
                            {{ isLoading ? 'Memproses...' : 'Masuk sekarang' }}
                            <ArrowRight :size="22" />
                        </button>
                    </form>

                    <div class="text-center mt-6">
                        <p class="text-[#a3a7b0] text-lg font-semibold">
                            Belum mendaftarkan bengkel?
                        </p>

                        <a
                            href="/register"
                            class="font-bold text-[#929386] hover:text-[#263e32]"
                        >
                            Daftar Bengkel
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>
</template>
