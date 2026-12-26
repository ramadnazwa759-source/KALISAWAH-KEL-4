@extends('layouts.app')

@section('title', 'Panduan Booking - Kalisawah Adventure')

@section('content')
    <section class="relative h-[50vh] min-h-[400px] w-full overflow-hidden flex items-center justify-center text-center">
        <img src="https://picsum.photos/id/1015/1920/1080" alt="Hero Background"
            class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-dark-navy/70"></div>
        <div class="relative z-10 px-6 max-w-5xl mx-auto pt-20">
            <h1 class="text-white text-4xl md:text-6xl font-black mb-6 leading-tight">
                Panduan <span class="text-secondary">Booking</span>
            </h1>
            <p class="text-gray-200 text-lg md:text-xl font-medium max-w-2xl mx-auto leading-relaxed">
                Ikuti langkah mudah berikut untuk melakukan pemesanan paket wisata Kalisawah Adventure melalui WhatsApp.
            </p>
        </div>
    </section>

    <section class="py-24 px-6 md:px-20 bg-white">
        <div class="max-w-4xl mx-auto">

            <div class="space-y-20 relative">
                <div class="absolute left-[50%] top-0 bottom-0 w-1 bg-gray-100 -translate-x-1/2 hidden md:block"></div>

                {{-- Langkah 1 --}}
                <div class="relative flex flex-col md:flex-row items-center gap-8 md:gap-20">
                    <div class="flex-1 text-center md:text-right order-2 md:order-1">
                        <h3 class="text-2xl font-black text-dark-navy mb-4">1. Pilih Paket Adventure</h3>
                        <p class="text-gray-500 leading-relaxed">
                            Jelajahi berbagai paket wisata kami seperti Rafting, Camping, dan Outbound.
                            Pilih paket yang sesuai dengan kebutuhan dan keinginan Anda.
                        </p>
                    </div>
                    <div class="relative z-10 w-20 h-20 bg-primary text-white rounded-3xl flex items-center justify-center text-3xl shadow-xl order-1 md:order-2 shrink-0">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div class="flex-1 order-3 hidden md:block"></div>
                </div>

                {{-- Langkah 2 --}}
                <div class="relative flex flex-col md:flex-row items-center gap-8 md:gap-20">
                    <div class="flex-1 order-3 md:order-1 hidden md:block"></div>
                    <div class="relative z-10 w-20 h-20 bg-secondary text-dark-navy rounded-3xl flex items-center justify-center text-3xl shadow-xl order-1 md:order-2 shrink-0">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div class="flex-1 text-center md:text-left order-2 md:order-3">
                        <h3 class="text-2xl font-black text-dark-navy mb-4">2. Lihat Detail Paket</h3>
                        <p class="text-gray-500 leading-relaxed">
                            Klik tombol Detail Paket untuk melihat informasi lengkap mengenai harga,
                            fasilitas, dan ketentuan paket wisata yang tersedia.
                        </p>
                    </div>
                </div>

                {{-- Langkah 3 --}}
                <div class="relative flex flex-col md:flex-row items-center gap-8 md:gap-20">
                    <div class="flex-1 text-center md:text-right order-2 md:order-1">
                        <h3 class="text-2xl font-black text-dark-navy mb-4">3. Hubungi Admin melalui WhatsApp</h3>
                        <p class="text-gray-500 leading-relaxed">
                            Setelah menentukan paket, klik tombol pemesanan untuk terhubung langsung
                            dengan admin Kalisawah Adventure melalui WhatsApp.
                        </p>
                    </div>
                    <div class="relative z-10 w-20 h-20 bg-primary text-white rounded-3xl flex items-center justify-center text-3xl shadow-xl order-1 md:order-2 shrink-0">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div class="flex-1 order-3 hidden md:block"></div>
                </div>

                {{-- Langkah 4 --}}
                <div class="relative flex flex-col md:flex-row items-center gap-8 md:gap-20">
                    <div class="flex-1 order-3 md:order-1 hidden md:block"></div>
                    <div class="relative z-10 w-20 h-20 bg-secondary text-dark-navy rounded-3xl flex items-center justify-center text-3xl shadow-xl order-1 md:order-2 shrink-0">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <div class="flex-1 text-center md:text-left order-2 md:order-3">
                        <h3 class="text-2xl font-black text-dark-navy mb-4">4. Kirim Permintaan Booking</h3>
                        <p class="text-gray-500 leading-relaxed">
                            Sampaikan tanggal kunjungan, jumlah peserta, serta informasi lain
                            yang diperlukan kepada admin untuk proses pemesanan.
                        </p>
                    </div>
                </div>

                {{-- Langkah 5 --}}
                <div class="relative flex flex-col md:flex-row items-center gap-8 md:gap-20">
                    <div class="flex-1 text-center md:text-right order-2 md:order-1">
                        <h3 class="text-2xl font-black text-dark-navy mb-4">5. Konfirmasi Pemesanan</h3>
                        <p class="text-gray-500 leading-relaxed">
                            Admin akan membantu memeriksa ketersediaan jadwal dan memberikan
                            informasi lebih lanjut mengenai pembayaran serta konfirmasi pemesanan.
                        </p>
                    </div>
                    <div class="relative z-10 w-20 h-20 bg-primary text-white rounded-3xl flex items-center justify-center text-3xl shadow-xl order-1 md:order-2 shrink-0">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="flex-1 order-3 hidden md:block"></div>
                </div>

                {{-- Langkah 6 --}}
                <div class="relative flex flex-col md:flex-row items-center gap-8 md:gap-20">
                    <div class="flex-1 order-3 md:order-1 hidden md:block"></div>
                    <div class="relative z-10 w-20 h-20 bg-secondary text-dark-navy rounded-3xl flex items-center justify-center text-3xl shadow-xl order-1 md:order-2 shrink-0">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="flex-1 text-center md:text-left order-2 md:order-3">
                        <h3 class="text-2xl font-black text-dark-navy mb-4">6. Nikmati Petualanganmu!</h3>
                        <p class="text-gray-500 leading-relaxed">
                            Setelah pemesanan dikonfirmasi, datanglah sesuai jadwal yang telah
                            disepakati. Ikuti arahan petugas dan nikmati pengalaman seru
                            bersama Kalisawah Adventure!
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tombol akhir --}}
            <div class="mt-16 bg-soft-blue rounded-[3rem] p-10 md:p-16 text-center shadow-inner">
                <h2 class="text-3xl md:text-4xl font-black text-dark-navy mb-6">
                    Siap Memulai Petualangan?
                </h2>
                <p class="text-gray-600 mb-10 max-w-lg mx-auto">
                    Temukan paket wisata favoritmu dan hubungi admin kami untuk melakukan pemesanan!
                </p>
                <a href="{{ route('landing-page.home') }}#pilih-paket"
                    class="inline-block bg-primary text-white px-10 py-4 rounded-2xl font-black shadow-xl hover:bg-hover-primary hover:-translate-y-1 active:scale-95 transition-all uppercase tracking-widest">
                    Pilih Paket
                </a>
            </div>

        </div>
    </section>
@endsection
```
