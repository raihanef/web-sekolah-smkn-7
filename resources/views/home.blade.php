<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK 7 SAMARINDA - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'royal-purple': '#6A0DAD',
                        'bright-purple': '#8E2DE2',
                        'deep-purple': '#7B2CBF',
                        'vivid-violet': '#9D4EDD',
                        'soft-violet': '#C77DFF',
                        'light-violet': '#E0AAFF',
                        'soft-white': '#F5F5F7'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(138, 13, 173, 0.3);
            }

            50% {
                box-shadow: 0 0 40px rgba(138, 13, 173, 0.6);
            }
        }

        @keyframes gradient-shift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-slideInLeft {
            animation: slideInLeft 0.8s ease-out forwards;
        }

        .animate-slideInRight {
            animation: slideInRight 0.8s ease-out forwards;
        }

        .animate-pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #6A0DAD, #8E2DE2, #9D4EDD);
            background-size: 200% 200%;
            animation: gradient-shift 8s ease infinite;
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(106, 13, 173, 0.3);
        }

        .nav-link {
            position: relative;
            transition: color 0.3s;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #C77DFF;
            transition: width 0.3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .parallax {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .text-gradient {
            background: linear-gradient(135deg, #8E2DE2, #C77DFF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(50px);
            opacity: 0.3;
            animation: float 6s ease-in-out infinite;
        }

        .scroll-reveal {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s;
        }

        .scroll-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="bg-soft-white">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50 transition-all duration-300" id="navbar">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3 animate-slideInLeft">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-royal-purple to-vivid-violet rounded-full flex items-center justify-center text-white font-bold text-l">
                        SMK7
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-royal-purple">SMK Negeri 7</h1>
                        <p class="text-xs text-gray-600">Teknologi & Inovasi</p>
                    </div>
                </div>

                <div class="hidden md:flex space-x-8 animate-fadeInUp">
                    <a href="/" class="nav-link text-gray-700 hover:text-royal-purple font-medium">Home</a>
                    <div class="relative group">
                        <button class="nav-link text-gray-700 hover:text-royal-purple font-medium">
                            Profile
                        </button>

                        <div class="absolute left-0 mt-2 top-full w-48 bg-white shadow-xl rounded-lg py-2
                                opacity-0 invisible group-hover:opacity-100 group-hover:visible
                                transition-all duration-150">
                            <a href="{{ route('history') }}" class="block px-4 py-2 hover:bg-light-violet">
                                Sejarah
                            </a>
                            <a href="{{ route('vision-mission') }}" class="block px-4 py-2 hover:bg-light-violet">
                                Visi & Misi
                            </a>
                            <a href="{{ route('majors') }}" class="block px-4 py-2 hover:bg-light-violet">
                                Jurusan
                            </a>
                            <a href="{{ route('goals') }}" class="block px-4 py-2 hover:bg-light-violet">
                                Tujuan
                            </a>
                        </div>
                    </div>


                    <a href="{{ route('news.index') }}" 
                        class="nav-link text-gray-700 hover:text-royal-purple font-medium">
                            Berita
                        </a>
                        <a href="{{ route('osis.index') }}" 
                        class="nav-link text-gray-700 hover:text-royal-purple font-medium">
                            Kegiatan OSIS
                        </a>
                        <a href="{{ route('teachers.index') }}" 
                        class="nav-link text-gray-700 hover:text-royal-purple font-medium">
                            Guru
                        </a>
                        <a href="{{ route('students.index') }}" 
                        class="nav-link text-gray-700 hover:text-royal-purple font-medium">
                            Siswa
                        </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative gradient-bg min-h-screen flex items-center justify-center overflow-hidden mt-16">
        <div class="blob bg-soft-violet w-96 h-96 top-20 left-10"></div>
        <div class="blob bg-bright-purple w-80 h-80 bottom-20 right-10" style="animation-delay: 2s;"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center">
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 animate-fadeInUp">
                    Selamat Datang di
                    <br>
                    <span class="text-light-violet">SMK Negeri 7</span>
                </h1>
                <p class="text-xl md:text-2xl text-white/90 mb-8 animate-fadeInUp" style="animation-delay: 0.2s;">
                    Mencetak Generasi Unggul, Kompeten, dan Berkarakter
                </p>
                <div class="flex justify-center space-x-4 animate-fadeInUp" style="animation-delay: 0.4s;">
                    <a href="/profile/majors"
                        class="bg-white text-royal-purple px-8 py-4 rounded-full font-semibold hover:shadow-2xl transform hover:scale-105 transition duration-300">
                        Jelajahi Jurusan
                    </a>
                    <a href="/news"
                        class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-royal-purple transition duration-300">
                        Berita Terkini
                    </a>
                </div>
            </div>

            <div class="mt-16 animate-float">
                <svg class="mx-auto w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </div>
        </div>
    </section>

    <!-- Sambutan Kepala Sekolah -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="scroll-reveal">
                    <div class="relative">
                        <div
                            class="absolute -top-6 -left-6 w-72 h-72 bg-light-violet rounded-full filter blur-3xl opacity-30">
                        </div>
                        <img src="{{ asset('storage/news/kepalasekolah.svg') }}" alt="Kepala Sekolah"
                            class="relative rounded-3xl shadow-2xl card-hover">
                    </div>
                </div>

                <div class="scroll-reveal">
                    <span class="text-bright-purple font-semibold text-sm uppercase tracking-wider">Sambutan</span>
                    <h2 class="text-4xl font-bold text-royal-purple mt-3 mb-6">
                        Kepala Sekolah
                    </h2>
                    <div class="w-30 h-1 bg-gradient-to-r from-royal-purple to-soft-violet mb-6"></div>

                    <p class="text-gray-700 leading-relaxed mb-4">
                        <strong>Assalamualaikum Wr. Wb.</strong>
                    </p>

                    <p class="text-gray-700 leading-relaxed mb-4">
                        Mengembangkan bidang keahlian Teknologi Informasi dan Komunikasi, Memberikan kontribusi bagi
                        percepatan pembangunan di Kalimantan Timur, Mengembangkan manajemen pendidikan berbasis sekolah
                        secara pro aktif dan kreatif, dan Memacu perkembangan pendidikan yang lebih kompetitif dan
                        mandiri.
                    </p>

                    <p class="text-gray-700 leading-relaxed mb-6">
                        Kami berkomitmen untuk menghasilkan lulusan yang tidak hanya kompeten di bidangnya,
                        tetapi juga memiliki akhlak mulia dan siap bersaing di dunia kerja maupun melanjutkan
                        pendidikan ke jenjang yang lebih tinggi.
                    </p>

                    <div class="border-l-4 border-bright-purple pl-4 py-2 bg-light-violet/10 rounded">
                        <p class="text-royal-purple font-medium italic">
                            "Pendidikan adalah senjata paling ampuh untuk mengubah dunia"
                        </p>
                    </div>

                    <div class="mt-6">
                        <p class="font-semibold text-royal-purple">Anda Supanda, S.Pd., M.Pd.</p>
                        <p class="text-sm text-gray-600">Kepala SMK 7</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <section class="py-16 bg-gradient-to-br from-royal-purple via-bright-purple to-vivid-violet">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center text-white scroll-reveal">
                    <div class="text-5xl font-bold mb-2 ">1500+</div>
                    <p class="text-light-violet text-lg">Siswa Aktif</p>
                </div>
                <div class="text-center text-white scroll-reveal" style="transition-delay: 0.1s;">
                    <div class="text-5xl font-bold mb-2 ">80+</div>
                    <p class="text-light-violet text-lg">Tenaga Pendidik</p>
                </div>
                <div class="text-center text-white scroll-reveal" style="transition-delay: 0.2s;">
                    <div class="text-5xl font-bold mb-2">3</div>
                    <p class="text-light-violet text-lg">Program Keahlian</p>
                </div>
                <div class="text-center text-white scroll-reveal" style="transition-delay: 0.3s;">
                    <div class="text-5xl font-bold mb-2 ">95%</div>
                    <p class="text-light-violet text-lg">Tingkat Kelulusan</p>
                </div>
            </div>
        </div>
    </section>

    @php
    use Illuminate\Support\Str;
    @endphp

    <!-- Latest News -->
    <section class="py-20 bg-soft-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12 scroll-reveal">
                <span class="text-bright-purple font-semibold text-sm uppercase tracking-wider">Informasi</span>
                <h2 class="text-4xl font-bold text-royal-purple mt-3 mb-4">Berita Terkini</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-royal-purple to-soft-violet mx-auto"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($latestNews as $index => $news)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover scroll-reveal" @if($index===1)
                    style="transition-delay: 0.1s;" @elseif($index===2) style="transition-delay: 0.2s;" @endif>

                    {{-- Gambar berita --}}
                    <img src="{{ $news->image ? asset('storage/' . $news->image) : 'https://via.placeholder.com/400x250/8E2DE2/FFFFFF?text=Berita' }}"
                        alt="{{ $news->title }}" class="w-full h-48 object-cover">

                    <div class="p-6">
                        {{-- Tanggal publish --}}
                        <span class="text-xs text-bright-purple font-semibold">
                            {{ $news->published_at ? $news->published_at->format('d M Y') : $news->created_at->format('d M Y') }}
                        </span>

                        {{-- Judul --}}
                        <h3 class="text-xl font-bold text-gray-800 mt-2 mb-3 break-words">
                            {{ $news->title }}
                        </h3>

                        {{-- Excerpt konten --}}
                        <p class="text-gray-600 text-sm mb-4 break-words">
                            {{ Str::limit(strip_tags($news->content), 110, '...') }}
                        </p>

                        {{-- Link ke detail berita --}}
                        <a href="{{ route('news.show', $news->slug) }}"
                            class="text-bright-purple font-semibold hover:underline">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-3">
                    <p class="text-center text-gray-500">
                        Belum ada berita yang dipublikasikan.
                    </p>
                </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('news.index') }}"
                    class="inline-block bg-gradient-to-r from-royal-purple to-bright-purple text-white px-8 py-3 rounded-full font-semibold hover:shadow-xl transform hover:scale-105 transition duration-300">
                    Lihat Semua Berita
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 text-light-violet">SMK Negeri 7</h3>
                    <p class="text-gray-400 text-sm">Mencetak generasi unggul dan berkarakter untuk masa depan Indonesia
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold mb-4 text-soft-violet">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/profile/history"
                                class="text-gray-400 hover:text-light-violet transition">Sejarah</a></li>
                        <li><a href="/profile/vision-mission"
                                class="text-gray-400 hover:text-light-violet transition">Visi & Misi</a></li>
                        <li><a href="/profile/majors"
                                class="text-gray-400 hover:text-light-violet transition">Jurusan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4 text-soft-violet">Informasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/news" class="text-gray-400 hover:text-light-violet transition">Berita</a></li>
                        <li><a href="/osis-activities" class="text-gray-400 hover:text-light-violet transition">Kegiatan
                                OSIS</a></li>
                        <li><a href="/teachers" class="text-gray-400 hover:text-light-violet transition">Data Guru</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4 text-soft-violet">Kontak</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>Jl. Aminah Syukur No.82</li>
                        <li>Samarinda, Indonesia</li>
                        <li>Phone: (021) 1234-5678</li>
                        <li>Email: info@smkn7tek.sch.id</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2025 SMK Negeri 7 Samarinda. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Scroll reveal animation
        const scrollReveal = () => {
            const reveals = document.querySelectorAll('.scroll-reveal');
            reveals.forEach(element => {
                const windowHeight = window.innerHeight;
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;

                if (elementTop < windowHeight - elementVisible) {
                    element.classList.add('active');
                }
            });
        };

        window.addEventListener('scroll', scrollReveal);
        scrollReveal();

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-xl');
            } else {
                navbar.classList.remove('shadow-xl');
            }
        });
    </script>

<script>
    let lastScroll = 0;
    const navbar = document.getElementById("navbar");

    window.addEventListener("scroll", function () {
        let currentScroll = window.pageYOffset;

        // Jika belum lewat 80px dari atas, navbar harus SELALU tampil
        if (currentScroll <= 80) {
            navbar.style.transform = "translateY(0)";
            lastScroll = currentScroll;
            return;
        }

        // Jika scroll turun → sembunyikan navbar
        if (currentScroll > lastScroll) {
            navbar.style.transform = "translateY(-100%)";
        } 
        // Jika scroll naik → tampilkan navbar
        else {
            navbar.style.transform = "translateY(0)";
        }

        lastScroll = currentScroll;
    });
</script>


</body>

</html>