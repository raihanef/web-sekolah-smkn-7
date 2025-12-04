<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SMK 7 SAMARINDA</title>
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
            <h1 class="text-5xl font-bold text-white mb-4 animate-fadeInUp">Data Siswa</h1>
            <p class="text-xl text-white/90 animate-fadeInUp" style="animation-delay: 0.2s;">Siswa-siswi Berprestasi SMK 7 SAMARINDA</p>
        </div>
    </div>

    <!-- Search & Filter Section -->
    <div class="container mx-auto px-6 -mt-8 relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow-2xl p-6">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1 relative">
                        <input 
                            type="text" 
                            id="searchInput"
                            placeholder="Cari siswa berdasarkan nama atau NIS..." 
                            class="w-full px-6 py-3 pr-12 rounded-full border-2 border-vivid-violet focus:outline-none focus:ring-4 focus:ring-vivid-violet/30"
                            onkeyup="searchStudents()"
                        >
                        <button class="absolute right-4 top-1/2 transform -translate-y-1/2 text-vivid-violet">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>
                    <select id="majorFilter" onchange="filterByMajor()" class="px-6 py-3 rounded-full border-2 border-vivid-violet focus:outline-none focus:ring-4 focus:ring-vivid-violet/30">
                        <option value="">Semua Jurusan</option>
                        @foreach($majors as $major)
                            <option value="{{ strtolower($major->name) }}">{{ $major->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Students Grid -->
    <div class="container mx-auto px-6 py-20">
        <div class="max-w-7xl mx-auto">
            @if($students && $students->count() > 0)
                <!-- Stats by Major -->
                <div class="grid md:grid-cols-3 gap-6 mb-12">
                    @foreach($majors as $index => $major)
                        <div class="bg-gradient-to-br 
                            @if($index % 3 == 0) from-royal-purple to-bright-purple 
                            @elseif($index % 3 == 1) from-bright-purple to-vivid-violet 
                            @else from-vivid-violet to-soft-violet 
                            @endif 
                            rounded-2xl p-6 text-white text-center shadow-2xl">
                            <div class="text-4xl font-bold mb-2">{{ $students->where('major_id', $major->id)->count() }}</div>
                            <p class="text-lg">{{ $major->name }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="grid md:grid-cols-4 gap-6" id="studentsContainer">
                    @foreach($students as $student)
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover student-item" 
                             data-name="{{ strtolower($student->name) }}" 
                             data-nis="{{ strtolower($student->nis) }}"
                             data-major="{{ $student->major ? strtolower($student->major->name) : '' }}">
                            <div class="relative">
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gradient-to-br from-vivid-violet to-soft-violet flex items-center justify-center">
                                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3 bg-white px-3 py-1 rounded-full shadow-lg">
                                    <span class="text-xs font-semibold text-vivid-violet">{{ $student->nis }}</span>
                                </div>
                            </div>
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-1">{{ $student->name }}</h3>
                                
                                @if($student->major)
                                    <div class="flex items-center mb-2">
                                        <svg class="w-4 h-4 mr-2 text-vivid-violet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                        <span class="text-xs text-gray-600">{{ $student->major->name }}</span>
                                    </div>
                                @endif

                                @if($student->admission_year)
                                    <div class="flex items-center mb-2">
                                        <svg class="w-4 h-4 mr-2 text-vivid-violet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span class="text-xs text-gray-600">Angkatan {{ $student->admission_year }}</span>
                                    </div>
                                @endif

                                @if($student->gender)
                                    <div class="mt-3 inline-block px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $student->gender == 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                                        {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- No Results Message -->
                <div id="noResults" class="hidden text-center py-20">
                    <div class="text-6xl mb-4">🔍</div>
                    <p class="text-gray-600 text-xl">Siswa tidak ditemukan</p>
                </div>
            @else
                <div class="text-center py-20">
                    <div class="text-6xl mb-4">👨‍🎓</div>
                    <p class="text-gray-600 text-xl">Belum ada data siswa tersedia</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 text-light-violet">SMK 7 SAMARINDA</h3>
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
        function searchStudents() {
            filterStudents();
        }

        function filterByMajor() {
            filterStudents();
        }

        function filterStudents() {
            const searchValue = document.getElementById('searchInput').value.toLowerCase();
            const majorValue = document.getElementById('majorFilter').value.toLowerCase();
            const studentItems = document.querySelectorAll('.student-item');
            const noResults = document.getElementById('noResults');
            let visibleCount = 0;

            studentItems.forEach(item => {
                const name = item.getAttribute('data-name');
                const nis = item.getAttribute('data-nis');
                const major = item.getAttribute('data-major');
                
                const matchSearch = name.includes(searchValue) || nis.includes(searchValue);
                const matchMajor = majorValue === '' || major.includes(majorValue);
                
                if (matchSearch && matchMajor) {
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