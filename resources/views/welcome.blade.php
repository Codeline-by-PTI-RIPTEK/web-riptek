<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About RISTEK Page</title>
    
    <!-- Memuat Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Memuat font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Menerapkan font Inter sebagai default -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        /* Opsi: Menambahkan pola latar belakang bintang/sparkle yang samar */
        .hero-bg-pattern {
            background-color: #6d28d9; /* Ini adalah bg-violet-700 */
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(255,255,255,0.05) 2%, transparent 10%),
                radial-gradient(circle at 75% 75%, rgba(255,255,255,0.05) 2%, transparent 10%),
                radial-gradient(circle at 10% 80%, rgba(255,255,255,0.03) 1%, transparent 5%),
                radial-gradient(circle at 80% 15%, rgba(255,255,255,0.03) 1%, transparent 5%);
        }

        /* Definisi untuk elemen sparkle (dari kode Anda) */
        .sparkle {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: sparkle-animation 5s infinite alternate;
        }

        @keyframes sparkle-animation {
            0% { transform: scale(0.8); opacity: 0.3; }
            100% { transform: scale(1.2); opacity: 0.7; }
        }
    </style>
</head>
<body class="bg-white font-sans antialiased">

    <!-- 1. Navbar (Sesuai permintaan Anda) -->
    <!-- Saya menambahkan shadow-sm untuk sedikit pemisah -->
    <nav class="sticky top-0 z-30 bg-white w-full shadow-sm">
        <div class="container mx-auto px-6 lg:px-12 py-5 flex justify-between items-center">
            <!-- Logo dan Hashtag -->
            <div class="flex items-center space-x-2">
                <span class="text-4xl font-extrabold text-violet-700">R</span>
                <div>
                    <div class="font-bold text-base text-gray-900 leading-tight">RISTEK FASILKOM UI</div>
                    <div class="text-xs text-gray-500 font-medium">#BEYONDBOUNDARIES</div>
                </div>
            </div>
            
            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center space-x-10">
                <a href="#" class="text-gray-600 hover:text-violet-700 transition-colors">Home</a>
                <!-- Menandai 'About Us' sebagai halaman aktif -->
                <a href="#" class="text-violet-700 font-semibold transition-colors">About Us</a>
                <a href="#" class="text-gray-600 hover:text-violet-700 transition-colors">Events</a>
                <a href="#" class="text-gray-600 hover:text-violet-700 transition-colors">Portfolio</a>
                <div class="flex items-center space-x-4">
                    <a href="#"
                        class="text-violet-700 border border-violet-700 rounded-lg px-5 py-2.5 text-sm font-semibold hover:bg-violet-50 transition-colors">
                        Partner With Us
                    </a>
                    <a href="#"
                        class="text-white bg-violet-700 rounded-lg px-5 py-2.5 text-sm font-semibold hover:bg-violet-800 transition-colors shadow-md shadow-violet-200">
                        Register As Client
                    </a>
                </div>
            </div>
            
            <!-- Tombol Menu Mobile -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-800" aria-label="Toggle mobile menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu Mobile (Tersembunyi secara default) -->
        <div id="mobile-menu" class="hidden md:hidden px-6 pb-4 space-y-2">
            <a href="#" class="block text-gray-600 hover:text-violet-700 transition-colors">Home</a>
            <a href="#" class="block text-violet-700 font-semibold transition-colors">About Us</a>
            <a href="#" class="block text-gray-600 hover:text-violet-700 transition-colors">Events</a>
            <a href="#" class="block text-gray-600 hover:text-violet-700 transition-colors">Portfolio</a>
            <hr class="my-2">
            <a href="#"
                class="block text-violet-700 border border-violet-700 rounded-lg px-4 py-2 text-sm font-semibold hover:bg-violet-50 transition-colors text-center">
                Partner With Us
            </a>
            <a href="#"
                class="block text-white bg-violet-700 rounded-lg px-4 py-2 text-sm font-semibold hover:bg-violet-800 transition-colors shadow-md shadow-violet-200 text-center">
                Register As Client
            </a>
        </div>
    </nav>

    <main class="relative">
        
        <!-- Hero Section -->
        <!-- Menggunakan kelas .hero-bg-pattern dari <style> -->
        <section class="relative hero-bg-pattern text-white pt-16 pb-40 overflow-hidden">
            <!-- Elemen Dekoratif Sparkle -->
            <div class="sparkle opacity-50" style="width: 80px; height: 80px; top: 10%; left: 15%;"></div>
            <div class="sparkle opacity-50" style="width: 40px; height: 40px; top: 20%; right: 10%;"></div>
            <div class="sparkle opacity-50" style="width: 60px; height: 60px; bottom: 10%; left: 5%;"></div>
            <div class="sparkle opacity-50" style="width: 100px; height: 100px; bottom: 20%; right: 20%;"></div>

            <div class="container mx-auto px-6 max-w-7xl relative z-10">
                <div class="flex flex-col md:flex-row items-center gap-16">
                    
                    <!-- Konten Kiri -->
                    <div class="md:w-1/2 text-center md:text-left">
                        <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">
                            About RISTEK
                        </h1>
                        <p class="text-lg text-indigo-100 mb-10 max-w-xl">
                            The biggest and coolest IT student organization in Indonesia. RISTEK is an independent organization operated by the students of the Faculty of Computer Science Universitas Indonesia that aims to cultivate students' interests in the fields of science and technology.
                        </p>
                        <a href="#" class="inline-block bg-white text-indigo-700 font-semibold px-8 py-3 rounded-lg shadow-md hover:bg-gray-100 transition-colors text-lg">
                            SIGs and Divisions
                        </a>
                    </div>
                    
                    <!-- Konten Kanan (Logo) -->
                    <div class="md:w-1/2 flex justify-center">
                        <div class="bg-white rounded-3xl shadow-2xl p-8 lg:p-12 transform lg:rotate-6 transition-transform hover:rotate-0 duration-300 ease-in-out">
                        <!-- Logo 'R' besar, meniru gaya navbar -->
                        <span class="text-9xl lg:text-[10rem] font-extrabold text-violet-700 select-none">R</span>
                    </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Vision, Mission & Values Section -->
        <!-- Bagian ini menggantikan 'Vision Section' dan 'Placeholder' yang lama -->
        <section class="relative bg-gray-100 pt-24 pb-20 -mt-24 rounded-t-3xl md:rounded-t-[4rem] z-10 overflow-hidden">
            <div class="container mx-auto px-6 max-w-7xl">
                
                <div class="flex flex-col md:flex-row gap-10 lg:gap-16">

                    <!-- Kiri: Navigasi Tab -->
                    <div class="md:w-1/4">
                        <!-- Dibuat sticky agar tetap terlihat saat scroll di desktop -->
                        <div class="bg-white rounded-xl shadow-sm sticky top-28 overflow-hidden md:overflow-visible">
                            
                            <!-- Tombol Toggle Mobile (hanya tampil di mobile) -->
                            <button id="sidebar-toggle-button" class="md:hidden w-full flex justify-between items-center p-4 border-b border-gray-200" aria-expanded="false" aria-controls="sidebar-menu">
                                <span class="font-semibold text-violet-700">Lihat Kategori</span>
                                <svg id="sidebar-toggle-icon" class="w-5 h-5 text-gray-500 transition-transform" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Daftar Menu -->
                            <ul id="sidebar-menu" class="space-y-1 p-3 hidden md:block">
                                <li>
                                    <!-- Status Aktif -->
                                    <a href="#" class="flex items-center gap-3 bg-violet-50 text-violet-700 font-semibold p-3 rounded-lg transition-colors">
                                        <span class="flex-shrink-0 w-6 h-6 rounded-md bg-gradient-to-br from-purple-500 to-indigo-500 flex items-center justify-center shadow-md">
                                            <!-- Ikon Bendera (Vision) - Sesuai gambar -->
                                            <svg class="w-3.5 h-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 015.472-.616m-18.9 0c-2.016.3-4.01.6-6.002.9A48.524 48.524 0 013 15" />
                                            </svg>
                                        </span>
                                        <span>Vision</span>
                                    </a>
                                </li>
                                <li>
                                    <!-- Status Inaktif -->
                                    <a href="#" class="flex items-center gap-3 text-gray-600 hover:bg-gray-100 hover:text-gray-900 p-3 rounded-lg transition-colors">
                                        <span class="flex-shrink-0 w-6 h-6 rounded-md bg-gradient-to-br from-pink-500 to-rose-500 flex items-center justify-center shadow-md">
                                            <!-- Ikon Sparkles (Mission) - Sesuai gambar -->
                                            <svg class="w-3.5 h-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                              <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 15l.813-.904m-2.828 0L6 15l.813.904m2.828-2.828L9 12l.813-.904m-2.828 0L6 12l.813.904m6.364 0l.813-.904L15 12l.813.904m-2.828 0l.813.904L15 15l.813-.904m2.828 2.828l.813.904L18 15l.813-.904m-2.828 0l.813-.904L18 12l.813.904M7.172 7.172L6.359 8.085 5.545 7.172l.813-.904L7.172 7.172zM12 21l.813-.904L12 19.19l-.813.904L12 21zm-2.828 0l.813-.904L9 19.19l-.813.904L9 21zm5.656 0l.813-.904L15 19.19l-.813.904L15 21zm-2.828-5.656l.813-.904L12 14.343l-.813.904L12 15.25zm5.656-5.656l.813-.904L18 8.788l-.813.904L18 9.692zM12 3l.813.904L12 4.81 11.187 3.904 12 3z" />
                                            </svg>
                                        </span>
                                        <span>Mission</span>
                                    </a>
                                </li>
                                <li>
                                    <!-- Status Inaktif -->
                                    <a href="#" class="flex items-center gap-3 text-gray-600 hover:bg-gray-100 hover:text-gray-900 p-3 rounded-lg transition-colors">
                                        <span class="flex-shrink-0 w-6 h-6 rounded-md bg-gradient-to-br from-yellow-400 to-orange-400 flex items-center justify-center shadow-md">
                                            <!-- Ikon Bintang (Value) - Sesuai gambar -->
                                            <svg class="w-3.5 h-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                              <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.539 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.98 9.11c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.95-.69l1.519-4.674z" />
                                            </svg>
                                        </span>
                                        <span>Value</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Kanan: Konten Tab (Tanpa box pembungkus) -->
                    <div class="md:w-3/4">
                        
                        <!-- Konten Vision (Aktif) -->
                        <div id="tab-vision">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">RISTEK Vision</h2>
                            <div class="space-y-6 text-gray-600 text-lg leading-relaxed">
                                <p>
                                    RISTEK Fasilkom UI is an independent and inclusive technological powerhouse dedicated to internal empowerment, meaningful collaborations, positive societal impact, and sustained brand excellence. We strive to build an everlasting <strong class="font-semibold text-gray-900">legacy</strong> of innovation and inclusivity, crafting a future in which our influence is recognized as a sign of technology leadership and <strong class="font-semibold text-gray-900">remarkable</strong> ecosystem.
                                </p>
                            </div>
                        </div>

                        <!-- Konten Mission (Tersembunyi, untuk masa depan) -->
                        <div id="tab-mission" class="hidden">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">RISTEK Mission</h2>
                            <p class="text-gray-600 text-lg leading-relaxed">Konten untuk Misi akan muncul di sini...</p>
                        </div>

                        <!-- Konten Value (Tersembunyi, untuk masa depan) -->
                        <div id="tab-value" class="hidden">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">RISTEK Value</h2>
                            <p class="text-gray-600 text-lg leading-relaxed">Konten untuk Value akan muncul di sini...</p>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- BARU: Achievements Section -->
        <section class="bg-gray-100 pt-0 pb-24"> <!-- Melanjutkan bg-gray-100, pt-0 karena section sebelumnya sudah punya pb -->
            <div class="container mx-auto px-6 max-w-7xl">
                
                <!-- Judul Section -->
                <div class="text-center max-w-3xl mx-auto mb-12 pt-16"> <!-- Padding atas internal -->
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        Here are some achievements that 
                        <span class="text-violet-700">validate our prowess</span> 
                        in the field of technology.
                    </h2>
                    <p class="text-lg text-gray-600">
                        Over the years, our members have conquered many IT competitions across the nation. They've become our pride who will continue to astonish us!
                    </p>
                </div>

                <!-- Konten Statistik -->
                <!-- Diubah: Menghapus gradient, background image, dan elemen absolut untuk background solid -->
                <div class="bg-violet-700 rounded-3xl p-8 md:p-12 text-white shadow-2xl shadow-violet-200">
                    
                    <!-- Disederhanakan: Menghapus 'relative' dan 'z-10' karena elemen dekoratif dihilangkan -->
                    <div class="text-center"> 
                        <span class="block text-sm font-semibold text-violet-200 uppercase tracking-wider">Spotlight our Remarkable</span>
                        <!-- Judul "Total Achievement" dengan warna berbeda -->
                        <h3 class="text-4xl md:text-5xl font-extrabold my-2 text-white">
                            Total <span class="text-yellow-300">Achievement</span>
                        </h3>

                        <!-- Grid Statistik -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 md:gap-6 mt-10">
                            <!-- Stat 1 -->
                            <div class="bg-white rounded-2xl p-6 text-center shadow-lg transform transition-transform hover:scale-105 duration-300">
                                <div class="text-4xl lg:text-5xl font-extrabold text-violet-700">100+</div>
                                <div class="text-sm font-semibold text-gray-700 mt-2">All Achievement</div>
                            </div>
                            <!-- Stat 2 -->
                            <div class="bg-white rounded-2xl p-6 text-center shadow-lg transform transition-transform hover:scale-105 duration-300">
                                <div class="text-4xl lg:text-5xl font-extrabold text-violet-700">30+</div>
                                <div class="text-sm font-semibold text-gray-700 mt-2">Project Achievement</div>
                            </div>
                            <!-- Stat 3 -->
                            <div class="bg-white rounded-2xl p-6 text-center shadow-lg transform transition-transform hover:scale-105 duration-300">
                                <div class="text-4xl lg:text-5xl font-extrabold text-violet-700">70+</div>
                                <div class="text-sm font-semibold text-gray-700 mt-2">Competition Achievement</div>
                            </div>
                            <!-- Stat 4 -->
                            <div class="bg-white rounded-2xl p-6 text-center shadow-lg transform transition-transform hover:scale-105 duration-300">
                                <div class="text-4xl lg:text-5xl font-extrabold text-violet-700">3</div>
                                <div class="text-sm font-semibold text-gray-700 mt-2">Research Achievement</div>
                            </div>
                            <!-- Stat 5 -->
                            <div class="bg-white rounded-2xl p-6 text-center shadow-lg transform transition-transform hover:scale-105 duration-300 col-span-2 sm:col-span-1 md:col-span-1">
                                <div class="text-4xl lg:text-5xl font-extrabold text-violet-700">5</div>
                                <div class="text-sm font-semibold text-gray-700 mt-2">Program Achievement</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- 3. Footer Sederhana -->
    <footer class="bg-gray-50">
        <div class="container mx-auto px-6 lg:px-12 py-10 text-center text-gray-500 text-sm">
            © 2025 RISTEK Fasilkom UI. All rights reserved.
        </div>
    </footer>

    <!-- Script untuk menu mobile -->
    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // <!-- BARU: Script untuk sidebar Visi/Misi -->
        document.getElementById('sidebar-toggle-button').addEventListener('click', function() {
            var menu = document.getElementById('sidebar-menu');
            var icon = document.getElementById('sidebar-toggle-icon');
            var button = this;

            var isHidden = menu.classList.toggle('hidden');
            
            // Update ARIA attribute untuk aksesibilitas
            button.setAttribute('aria-expanded', !isHidden);

            // Putar ikon panah
            if (isHidden) {
                icon.classList.remove('rotate-180');
            } else {
                icon.classList.add('rotate-180');
            }
        });
    </script>

</body>
</html>