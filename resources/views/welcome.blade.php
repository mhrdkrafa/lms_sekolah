<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMA Nusantara Jakarta | Sistem Informasi Akademik Terpadu</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts / Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        
        /* Custom Blob Animation */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        
        /* Premium Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .dark .glass {
            background: rgba(17, 24, 39, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 overflow-x-hidden selection:bg-indigo-500 selection:text-white">

    <!-- Decorative Background Blobs -->
    <div class="fixed inset-0 w-full h-full pointer-events-none overflow-hidden z-[-1]">
        <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob dark:bg-purple-900 dark:mix-blend-screen dark:opacity-20"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000 dark:bg-indigo-900 dark:mix-blend-screen dark:opacity-20"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000 dark:bg-blue-900 dark:mix-blend-screen dark:opacity-20"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-300 py-4" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass rounded-2xl flex justify-between items-center h-16 px-6 shadow-sm">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-violet-600 text-white rounded-xl flex items-center justify-center font-bold text-xl shadow-lg shadow-indigo-500/30">
                        N
                    </div>
                    <span class="font-bold text-xl tracking-tight text-slate-900 dark:text-white">
                        SMA <span class="text-indigo-600 dark:text-indigo-400">Nusantara</span>
                    </span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#beranda" class="text-sm font-semibold text-slate-700 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400 transition-colors">Beranda</a>
                    <a href="#fitur" class="text-sm font-semibold text-slate-700 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400 transition-colors">Fitur Unggulan</a>
                    <a href="#portal" class="text-sm font-semibold text-slate-700 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400 transition-colors">Akses Portal</a>
                </div>

                <!-- CTA Button -->
                <div class="hidden md:flex items-center">
                    <a href="/admin/login" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white transition-all bg-slate-900 rounded-xl hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 dark:focus:ring-white dark:focus:ring-offset-slate-900 shadow-md hover:shadow-lg hover:-translate-y-0.5">
                        Masuk Portal <span aria-hidden="true" class="ml-2">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-medium text-sm mb-8 ring-1 ring-inset ring-indigo-500/20">
                    <span class="flex h-2 w-2 rounded-full bg-indigo-600 dark:bg-indigo-400"></span>
                    Sistem Akademik Digital Terpadu 2026
                </div>
                
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-8 leading-[1.1]">
                    Masa Depan Pendidikan <br class="hidden md:block"/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-600 dark:from-indigo-400 dark:to-violet-400">
                        Dimulai dari Sini.
                    </span>
                </h1>
                
                <p class="mt-4 text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                    Platform manajemen pembelajaran komprehensif yang menghubungkan Siswa, Guru, dan Orang Tua dalam satu ekosistem cerdas. Memantau nilai, tugas, dan SPP kini semudah membalik telapak tangan.
                </p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="/student/login" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-white transition-all duration-200 bg-indigo-600 border border-transparent rounded-xl shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 hover:shadow-lg hover:-translate-y-0.5">
                        <div class="w-5 h-5 mr-2">
                            <x-heroicon-o-academic-cap />
                        </div>
                        Portal Siswa
                    </a>
                    <a href="/parent/login" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-slate-700 transition-all duration-200 bg-white border border-slate-200 rounded-xl shadow-sm hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white hover:shadow-lg hover:-translate-y-0.5">
                        <div class="w-5 h-5 mr-2">
                            <x-heroicon-o-users />
                        </div>
                        Portal Orang Tua
                    </a>
                </div>
            </div>

            <!-- Hero Image/Mockup (Glassmorphism card) -->
            <div class="mt-16 lg:mt-24 max-w-5xl mx-auto relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-violet-500 rounded-3xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative glass rounded-3xl p-2 ring-1 ring-white/50 dark:ring-white/10 shadow-2xl">
                    <div class="bg-slate-100/50 dark:bg-slate-900/50 rounded-2xl overflow-hidden backdrop-blur-xl border border-white/20 dark:border-white/5 h-64 md:h-96 flex items-center justify-center relative">
                        <!-- Abstract Dashboard UI Mockup -->
                        <div class="w-full h-full p-4 md:p-8 flex flex-col gap-4">
                            <!-- Header Mockup -->
                            <div class="flex justify-between items-center w-full">
                                <div class="w-32 h-6 bg-slate-200 dark:bg-slate-800 rounded-md animate-pulse"></div>
                                <div class="w-10 h-10 bg-slate-200 dark:bg-slate-800 rounded-full animate-pulse"></div>
                            </div>
                            <!-- Body Mockup -->
                            <div class="flex gap-4 h-full mt-4">
                                <!-- Sidebar -->
                                <div class="w-1/4 h-full bg-slate-200 dark:bg-slate-800 rounded-xl animate-pulse hidden md:block"></div>
                                <!-- Content -->
                                <div class="w-full md:w-3/4 h-full flex flex-col gap-4">
                                    <div class="flex gap-4">
                                        <div class="flex-1 h-24 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl animate-pulse"></div>
                                        <div class="flex-1 h-24 bg-purple-100 dark:bg-purple-900/30 rounded-xl animate-pulse"></div>
                                        <div class="flex-1 h-24 bg-blue-100 dark:bg-blue-900/30 rounded-xl animate-pulse"></div>
                                    </div>
                                    <div class="w-full flex-1 bg-slate-200 dark:bg-slate-800 rounded-xl animate-pulse"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-12 border-y border-slate-200/50 dark:border-slate-800/50 bg-white/40 dark:bg-slate-900/40 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-extrabold text-slate-900 dark:text-white mb-2">1,200+</div>
                    <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Siswa Aktif</div>
                </div>
                <div>
                    <div class="text-4xl font-extrabold text-slate-900 dark:text-white mb-2">85+</div>
                    <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Tenaga Pengajar</div>
                </div>
                <div>
                    <div class="text-4xl font-extrabold text-slate-900 dark:text-white mb-2">36</div>
                    <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Ruang Kelas Digital</div>
                </div>
                <div>
                    <div class="text-4xl font-extrabold text-slate-900 dark:text-white mb-2">100%</div>
                    <div class="text-sm font-medium text-slate-500 dark:text-slate-400">Terintegrasi Online</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features Section -->
    <section id="fitur" class="py-24 bg-slate-50/50 dark:bg-slate-950/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-indigo-600 dark:text-indigo-400 font-semibold tracking-wide uppercase text-sm mb-3">Fitur Unggulan</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mb-4">Satu Platform untuk Semua Kebutuhan Sekolah</h3>
                <p class="text-lg text-slate-600 dark:text-slate-400">Dari manajemen nilai akademik hingga pemantauan pembayaran SPP, semua dapat diakses secara real-time.</p>
            </div>

            <!-- Bento Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <!-- Feature 1 -->
                <div class="md:col-span-2 glass rounded-3xl p-8 hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-20 transition-opacity">
                        <div class="w-32 h-32 text-indigo-600">
                            <x-heroicon-o-book-open />
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center mb-6 ring-1 ring-indigo-500/20">
                        <div class="w-6 h-6">
                            <x-heroicon-o-book-open />
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Manajemen Akademik Lengkap</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed max-w-lg">Guru dapat mendistribusikan materi, memberikan tugas, dan mengelola bank soal Ujian secara terstruktur. Siswa dapat mengerjakan ujian CBT langsung melalui platform.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glass rounded-3xl p-8 hover:-translate-y-1 transition-transform duration-300">
                    <div class="w-12 h-12 bg-rose-100 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 rounded-2xl flex items-center justify-center mb-6 ring-1 ring-rose-500/20">
                        <div class="w-6 h-6">
                            <x-heroicon-o-credit-card />
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Keuangan & SPP</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Sistem penagihan otomatis untuk SPP dan iuran lainnya, mempermudah sekolah dan orang tua.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass rounded-3xl p-8 hover:-translate-y-1 transition-transform duration-300">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mb-6 ring-1 ring-emerald-500/20">
                        <div class="w-6 h-6">
                            <x-heroicon-o-users />
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Portal Orang Tua</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Pantau nilai rapor, absensi, dan jadwal akademik anak secara transparan dan instan kapan saja.</p>
                </div>

                <!-- Feature 4 -->
                <div class="md:col-span-2 glass rounded-3xl p-8 hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-20 transition-opacity">
                        <div class="w-32 h-32 text-amber-600">
                            <x-heroicon-o-megaphone />
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 rounded-2xl flex items-center justify-center mb-6 ring-1 ring-amber-500/20">
                        <div class="w-6 h-6">
                            <x-heroicon-o-megaphone />
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Pengumuman Terpusat</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed max-w-lg">Sistem notifikasi canggih untuk menyebarkan informasi penting sekolah kepada target spesifik (Hanya Guru, Seluruh Siswa, atau Orang Tua tertentu) tanpa terlewat.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portal Access Section -->
    <section id="portal" class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-slate-900 dark:bg-slate-950"></div>
        <!-- Decorative bg -->
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Pilih Gerbang Anda</h2>
                <p class="text-lg text-slate-400">Masuk ke dalam dashboard sesuai dengan peran Anda di sekolah.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Admin -->
                <a href="/admin/login" class="group bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1 backdrop-blur-md">
                    <div class="w-14 h-14 bg-blue-500/20 text-blue-400 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <div class="w-7 h-7">
                            <x-heroicon-o-shield-check />
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-2">Administrator</h4>
                    <p class="text-sm text-slate-400">Kelola master data, tahun ajaran, dan konfigurasi sistem.</p>
                </a>
                
                <!-- Teacher -->
                <a href="/teacher/login" class="group bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1 backdrop-blur-md">
                    <div class="w-14 h-14 bg-indigo-500/20 text-indigo-400 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <div class="w-7 h-7">
                            <x-heroicon-o-academic-cap />
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-2">Guru / Pengajar</h4>
                    <p class="text-sm text-slate-400">Kelola kelas, materi, tugas, dan nilai rapor siswa.</p>
                </a>

                <!-- Student -->
                <a href="/student/login" class="group bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1 backdrop-blur-md">
                    <div class="w-14 h-14 bg-emerald-500/20 text-emerald-400 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <div class="w-7 h-7">
                            <x-heroicon-o-user />
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-2">Portal Siswa</h4>
                    <p class="text-sm text-slate-400">Akses materi, kerjakan tugas CBT, dan lihat jadwal.</p>
                </a>

                <!-- Parent -->
                <a href="/parent/login" class="group bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1 backdrop-blur-md">
                    <div class="w-14 h-14 bg-rose-500/20 text-rose-400 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <div class="w-7 h-7">
                            <x-heroicon-o-users />
                        </div>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-2">Portal Orang Tua</h4>
                    <p class="text-sm text-slate-400">Pantau perkembangan anak dan informasi pembayaran.</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-50 dark:bg-slate-950 pt-16 pb-8 border-t border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 bg-gradient-to-br from-indigo-600 to-violet-600 text-white rounded-lg flex items-center justify-center font-bold text-lg">
                            N
                        </div>
                        <span class="font-bold text-xl tracking-tight text-slate-900 dark:text-white">
                            SMA Nusantara
                        </span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 max-w-sm">
                        Menjadi institusi pendidikan menengah atas terdepan yang menghasilkan generasi berprestasi, berkarakter, dan siap menghadapi tantangan global.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-semibold text-slate-900 dark:text-white mb-5">Kontak Kami</h4>
                    <ul class="space-y-3 text-slate-500 dark:text-slate-400 text-sm">
                        <li class="flex items-start gap-3">
                            <div class="w-5 h-5 mt-0.5"><x-heroicon-o-map-pin /></div>
                            Jl. Pendidikan Nasional No. 123,<br>Kebayoran Baru, Jakarta Selatan<br>DKI Jakarta, 12190
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-5 h-5"><x-heroicon-o-phone /></div>
                            (021) 555-0123
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-5 h-5"><x-heroicon-o-envelope /></div>
                            info@smanusantara-jkt.sch.id
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold text-slate-900 dark:text-white mb-5">Akses Cepat</h4>
                    <ul class="space-y-3 text-slate-500 dark:text-slate-400 text-sm">
                        <li><a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Tentang Sekolah</a></li>
                        <li><a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">PPDB 2026</a></li>
                        <li><a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Berita & Artikel</a></li>
                        <li><a href="/admin/login" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Masuk Admin</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="pt-8 border-t border-slate-200 dark:border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-slate-500 dark:text-slate-400 text-sm">
                    &copy; {{ date('Y') }} SMA Nusantara Jakarta. All rights reserved.
                </p>
                <div class="flex gap-4">
                    <!-- Social icons dummy -->
                    <a href="#" class="text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <span class="sr-only">Facebook</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                    </a>
                    <a href="#" class="text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <span class="sr-only">Instagram</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Simple Script for Navbar Scroll Effect -->
    <script>
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                navbar.classList.add('py-2');
                navbar.classList.remove('py-4');
            } else {
                navbar.classList.add('py-4');
                navbar.classList.remove('py-2');
            }
        });
    </script>
</body>
</html>
