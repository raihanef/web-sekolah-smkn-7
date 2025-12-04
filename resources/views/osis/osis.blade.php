<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kegiatan OSIS - SMK 7 SAMARINDA</title>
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
        .card-hover { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(106, 13, 173, 0.3); }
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
    <div class="bg-gradient-to-r from-vivid-violet to-soft-violet pt-32 pb-20">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-5xl font-bold text-white mb-4 animate-fadeInUp">Kegiatan OSIS</h1>
            <p class="text-xl text-white/90 animate-fadeInUp" style="animation-delay: 0.2s;">Organisasi Siswa Intra Sekolah yang Aktif dan Kreatif</p>
        </div>
    </div>

    <!-- Search Section -->
    <div class="container mx-auto px-6 -mt-8 relative z-10">
        <div class="max-w-2xl mx-auto">
            <div class="relative">
                <input 
                    type="text" 
                    id="searchInput"
                    placeholder="Cari kegiatan OSIS..." 
                    class="w-full px-6 py-4 pr-12 rounded-full shadow-2xl border-2 border-vivid-violet focus:outline-none focus:ring-4 focus:ring-vivid-violet/30"
                    onkeyup="searchActivities()"
                >
                <button class="absolute right-4 top-1/2 transform -translate-y-1/2 text-vivid-violet">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Activities Grid -->
    <div class="container mx-auto px-6 py-20">
        <div class="max-w-7xl mx-auto">
            @if($osisActivities && $osisActivities->count() > 0)
                <div class="grid md:grid-cols-3 gap-8" id="activitiesContainer">
                    @foreach($osisActivities as $activity)
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden break-words card-hover osis-item" data-title="{{ strtolower($activity->title) }}">
                            @if($activity->image)
                                <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-vivid-violet to-soft-violet flex items-center justify-center">
                                    <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs text-vivid-violet font-semibold">
                                        {{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }}
                                    </span>
                                    @if($activity->location)
                                        <div class="flex items-center text-gray-500 text-xs">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            {{ Str::limit($activity->location, 20) }}
                                        </div>
                                    @endif
                                </div>
                                <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2">{{ $activity->title }}</h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit(strip_tags($activity->description), 150) }}</p>
                                @if($activity->organizer)
                                    <div class="flex items-center text-sm text-gray-500 mb-4">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        {{ $activity->organizer }}
                                    </div>
                                @endif
                                <a href="/osis/{{ $activity->slug }}" class="inline-flex items-center text-vivid-violet font-semibold hover:text-royal-purple transition">
                                    Lihat Detail 
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($osisActivities->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $osisActivities->links() }}
                    </div>
                @endif

                <!-- No Results Message -->
                <div id="noResults" class="hidden text-center py-20">
                    <div class="text-6xl mb-4">🔍</div>
                    <p class="text-gray-600 text-xl">Kegiatan tidak ditemukan</p>
                </div>
            @else
                <div class="text-center py-20">
                    <div class="text-6xl mb-4">📅</div>
                    <p class="text-gray-600 text-xl">Belum ada kegiatan OSIS yang tersedia</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 text-light-violet">SMK   7 SAMARINDA</h3>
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
                <p>&copy; 2025 SMK 7 SAMARINDA. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function searchActivities() {
            const searchValue = document.getElementById('searchInput').value.toLowerCase();
            const activityItems = document.querySelectorAll('.osis-item');
            const noResults = document.getElementById('noResults');
            let visibleCount = 0;

            activityItems.forEach(item => {
                const title = item.getAttribute('data-title');
                if (title.includes(searchValue)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }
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