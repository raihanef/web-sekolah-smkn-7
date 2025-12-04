<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejarah - SMK 7 SAMARINDA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'royal-purple': '#6A0DAD',
                        'bright-purple': '#8E2DE2',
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
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
        .scroll-reveal { opacity: 0; transform: translateY(50px); transition: all 0.8s; }
        .scroll-reveal.active { opacity: 1; transform: translateY(0); }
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
    <div class="bg-gradient-to-r from-royal-purple to-bright-purple pt-32 pb-20">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-5xl font-bold text-white mb-4 animate-fadeInUp">Sejarah Sekolah</h1>
            <p class="text-xl text-white/90 animate-fadeInUp" style="animation-delay: 0.2s;">Perjalanan Panjang Menuju Keunggulan</p>
        </div>
    </div>

    <!-- Content Section -->
    <div class="container mx-auto px-6 py-20">
        <div class="max-w-5xl mx-auto">
            <!-- History Content from Database -->
            @if($profile && $profile->history)
                <div class="bg-white rounded-3xl shadow-2xl p-12 mb-12 scroll-reveal">
                    <div class="prose max-w-none">
                        <h2 class="text-3xl font-bold text-royal-purple mb-6">{{ $profile->school_name }}</h2>
                        <div class="text-gray-700 leading-relaxed text-lg">
                            {!! nl2br(e($profile->history)) !!}
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-3xl shadow-2xl p-12 mb-12 scroll-reveal">
                    <p class="text-center text-gray-600">Sejarah sekolah belum tersedia</p>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid md:grid-cols-4 gap-6 mb-12">
                <div class="bg-gradient-to-br from-royal-purple to-bright-purple rounded-2xl p-8 text-white text-center scroll-reveal transform hover:scale-105 transition">
                    <div class="text-5xl font-bold mb-2">1985</div>
                    <p class="text-lg">Tahun Berdiri</p>
                </div>
                <div class="bg-gradient-to-br from-bright-purple to-vivid-violet rounded-2xl p-8 text-white text-center scroll-reveal transform hover:scale-105 transition" style="transition-delay: 0.1s;">
                    <div class="text-5xl font-bold mb-2">{{ date('Y') - 1985 }}</div>
                    <p class="text-lg">Tahun Pengalaman</p>
                </div>
                <div class="bg-gradient-to-br from-vivid-violet to-soft-violet rounded-2xl p-8 text-white text-center scroll-reveal transform hover:scale-105 transition" style="transition-delay: 0.2s;">
                    <div class="text-5xl font-bold mb-2">5000+</div>
                    <p class="text-lg">Alumni Sukses</p>
                </div>
                <div class="bg-gradient-to-br from-soft-violet to-light-violet rounded-2xl p-8 text-gray-800 text-center scroll-reveal transform hover:scale-105 transition" style="transition-delay: 0.3s;">
                    <div class="text-5xl font-bold mb-2">100+</div>
                    <p class="text-lg">Prestasi Raih</p>
                </div>
            </div>

            <!-- Image Gallery -->
            <div class="grid md:grid-cols-3 gap-6">
                <div class="scroll-reveal">
                    <img src="https://via.placeholder.com/400x300/6A0DAD/FFFFFF?text=Gedung+Lama" alt="History" class="rounded-2xl shadow-lg w-full h-64 object-cover hover:scale-105 transition">
                    <p class="text-center mt-3 text-gray-600 font-medium">Gedung Sekolah 1985</p>
                </div>
                <div class="scroll-reveal" style="transition-delay: 0.1s;">
                    <img src="https://via.placeholder.com/400x300/8E2DE2/FFFFFF?text=Renovasi" alt="History" class="rounded-2xl shadow-lg w-full h-64 object-cover hover:scale-105 transition">
                    <p class="text-center mt-3 text-gray-600 font-medium">Renovasi Tahun 2000</p>
                </div>
                <div class="scroll-reveal" style="transition-delay: 0.2s;">
                    <img src="https://via.placeholder.com/400x300/9D4EDD/FFFFFF?text=Gedung+Baru" alt="History" class="rounded-2xl shadow-lg w-full h-64 object-cover hover:scale-105 transition">
                    <p class="text-center mt-3 text-gray-600 font-medium">Gedung Modern 2023</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 text-light-violet">SMK Negeri 1 Teknologi</h3>
                    <p class="text-gray-400 text-sm">Mencetak generasi unggul dan berkarakter untuk masa depan Indonesia</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-soft-violet">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/profile/sejarah" class="text-gray-400 hover:text-light-violet transition">Sejarah</a></li>
                        <li><a href="/profile/visi-misi" class="text-gray-400 hover:text-light-violet transition">Visi & Misi</a></li>
                        <li><a href="/profile/jurusan" class="text-gray-400 hover:text-light-violet transition">Jurusan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-soft-violet">Informasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/berita" class="text-gray-400 hover:text-light-violet transition">Berita</a></li>
                        <li><a href="/osis" class="text-gray-400 hover:text-light-violet transition">Kegiatan OSIS</a></li>
                        <li><a href="/guru" class="text-gray-400 hover:text-light-violet transition">Data Guru</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4 text-soft-violet">Kontak</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>Jl. Teknologi No. 123</li>
                        <li>Jakarta, Indonesia</li>
                        <li>Phone: (021) 1234-5678</li>
                        <li>Email: info@smkn1tek.sch.id</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2025 SMK Negeri 1 Teknologi. All rights reserved.</p>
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