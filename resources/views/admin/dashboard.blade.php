<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SMK Negeri 7 Teknologi</title>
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
        .sidebar-link {
            transition: all 0.3s;
        }
        .sidebar-link:hover {
            background: linear-gradient(135deg, #6A0DAD, #8E2DE2);
            transform: translateX(5px);
        }
        .sidebar-link.active {
            background: linear-gradient(135deg, #6A0DAD, #8E2DE2);
            box-shadow: 0 4px 10px rgba(106, 13, 173, 0.3);
        }
        .stat-card {
            transition: all 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(106, 13, 173, 0.2);
        }
    </style>
</head>
<body class="bg-soft-white">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-royal-purple to-bright-purple text-white flex-shrink-0">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <span class="text-royal-purple font-bold text-xl">S</span>
                    </div>
                    <div>
                        <h2 class="font-bold text-lg">Admin Panel</h2>
                        <p class="text-xs text-light-violet">SMK Negeri 7</p>
                    </div>
                </div>
                
                <nav class="space-y-2">
                    <a href="/admin/dashboard" class="sidebar-link active flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="/admin/news" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                        <span>Berita</span>
                    </a>
                    
                    <a href="/admin/osis" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>Kegiatan OSIS</span>
                    </a>
                    
                    <a href="/admin/teachers" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>Data Guru</span>
                    </a>
                    
                    <a href="/admin/students" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span>Data Siswa</span>
                    </a>
                    
                    <a href="/admin/subjects" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <span>Mata Pelajaran</span>
                    </a>

                    <a href="{{ route('admin.schedules.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Jadwal Pelajaran</span>
                    </a>

                    <a href="/admin/classes" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span>Kelola Kelas</span>
                    </a>
                    
                    <a href="/admin/attendance" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <span>Absensi</span>
                    </a>
                    
                    <div class="border-t border-white/20 my-4"></div>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between p-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                        <p class="text-sm text-gray-600">Selamat datang kembali, Admin!</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <button class="relative p-2 text-gray-600 hover:text-royal-purple transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        
                        <div class="flex items-center space-x-3">
                            <!-- <img src="https://via.placeholder.com/40/6A0DAD/FFFFFF?text=A" alt="Admin" class="w-10 h-10 rounded-full"> -->
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Admin Sekolah</p>
                                <p class="text-xs text-gray-600">Administrator</p>
                            </div>
                        </div>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf  
                            <button type="submit" class="text-red-500 hover:text-red-700 p-2 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border-l-4 border-royal-purple">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalStudents }}</p>
                                <p class="text-xs text-green-500 mt-1">Siswa terdaftar</p>
                                    <p class="text-xs mt-1 
                                        @if(isset($studentGrowthPercent) && $studentGrowthPercent !== null)
                                            {{ $studentGrowthPercent >= 0 ? 'text-green-500' : 'text-red-500' }}
                                        @else
                                            text-gray-500
                                        @endif
                                    ">
                                        @if(isset($studentGrowthPercent) && $studentGrowthPercent !== null)
                                            @if($studentGrowthPercent >= 0)
                                                ↑ {{ $studentGrowthPercent }}% dari bulan lalu
                                            @else
                                                ↓ {{ abs($studentGrowthPercent) }}% dari bulan lalu
                                            @endif
                                        @else
                                            Data bulan lalu belum tersedia
                                        @endif
                                    </p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-royal-purple to-bright-purple rounded-lg flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border-l-4 border-vivid-violet">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalTeachers }}</p>
                                <p class="text-xs text-green-500 mt-1">Guru terdaftar</p>
                                    <p class="text-xs text-green-500 mt-1">
                                        ↑ {{ $newTeachersThisMonth }} guru baru bulan ini
                                    </p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-vivid-violet to-soft-violet rounded-lg flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border-l-4 border-bright-purple">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalNews }}</p>
                                <p class="text-xs text-blue-500 mt-1">
                                    {{ $publishedNews }} dipublikasikan
                                </p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-bright-purple to-vivid-violet rounded-lg flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border-l-4 border-soft-violet">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalOsisActivities }}</p>
                                <p class="text-xs text-purple-500 mt-1">
                                    {{ $thisMonthOsis }} kegiatan bulan ini
                                </p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-soft-violet to-light-violet rounded-lg flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions & Recent Activity -->
                <div class="grid lg:grid-cols-2 gap-6 mb-8">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <a href="/admin/news/create" class="p-4 border-2 border-gray-200 rounded-lg hover:border-royal-purple hover:bg-light-violet/10 transition text-center">
                                <svg class="w-8 h-8 mx-auto mb-2 text-royal-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <p class="text-sm font-medium text-gray-700">Tambah Berita</p>
                            </a>
                            
                            <a href="/admin/students/create" class="p-4 border-2 border-gray-200 rounded-lg hover:border-vivid-violet hover:bg-light-violet/10 transition text-center">
                                <svg class="w-8 h-8 mx-auto mb-2 text-vivid-violet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                <p class="text-sm font-medium text-gray-700">Tambah Siswa</p>
                            </a>
                            
                            <a href="/admin/teachers/create" class="p-4 border-2 border-gray-200 rounded-lg hover:border-bright-purple hover:bg-light-violet/10 transition text-center">
                                <svg class="w-8 h-8 mx-auto mb-2 text-bright-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                <p class="text-sm font-medium text-gray-700">Tambah Guru</p>
                            </a>
                            
                            <a href="/admin/attendance/create" class="p-4 border-2 border-gray-200 rounded-lg hover:border-soft-violet hover:bg-light-violet/10 transition text-center">
                                <svg class="w-8 h-8 mx-auto mb-2 text-soft-violet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                <p class="text-sm font-medium text-gray-700">Input Absensi</p>
                            </a>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3 pb-4 border-b border-gray-100">
                                <div class="w-2 h-2 bg-royal-purple rounded-full mt-2"></div>
                                <div>
                                    <p class="text-sm text-gray-800 font-medium">Berita baru dipublikasikan</p>
                                    <p class="text-xs text-gray-500">2 jam yang lalu</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3 pb-4 border-b border-gray-100">
                                <div class="w-2 h-2 bg-vivid-violet rounded-full mt-2"></div>
                                <div>
                                    <p class="text-sm text-gray-800 font-medium">15 siswa baru ditambahkan</p>
                                    <p class="text-xs text-gray-500">5 jam yang lalu</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3 pb-4 border-b border-gray-100">
                                <div class="w-2 h-2 bg-bright-purple rounded-full mt-2"></div>
                                <div>
                                    <p class="text-sm text-gray-800 font-medium">Kegiatan OSIS diupdate</p>
                                    <p class="text-xs text-gray-500">1 hari yang lalu</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <div class="w-2 h-2 bg-soft-violet rounded-full mt-2"></div>
                                <div>
                                    <p class="text-sm text-gray-800 font-medium">Absensi hari ini selesai</p>
                                    <p class="text-xs text-gray-500">2 hari yang lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Tables Preview -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Siswa Terbaru</h3>
                        <a href="/admin/students" class="text-sm text-royal-purple hover:underline">Lihat Semua →</a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">NIS</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Nama</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Jurusan</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Tahun Masuk</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-gray-100 hover:bg-soft-white transition">
                                    <td class="py-3 px-4 text-sm">2025001</td>
                                    <td class="py-3 px-4 text-sm font-medium">Ahmad Rizky</td>
                                    <td class="py-3 px-4 text-sm">TKJ</td>
                                    <td class="py-3 px-4 text-sm">2025</td>
                                    
                                        
                                    
                                </tr>
                                <tr class="border-b border-gray-100 hover:bg-soft-white transition">
                                    <td class="py-3 px-4 text-sm">2025002</td>
                                    <td class="py-3 px-4 text-sm font-medium">Siti Nurhaliza</td>
                                    <td class="py-3 px-4 text-sm">RPL</td>
                                    <td class="py-3 px-4 text-sm">2025</td>
                                    
                                    
                                    
                                </tr>
                                <tr class="hover:bg-soft-white transition">
                                    <td class="py-3 px-4 text-sm">2025003</td>
                                    <td class="py-3 px-4 text-sm font-medium">Budi Santoso</td>
                                    <td class="py-3 px-4 text-sm">MM</td>
                                    <td class="py-3 px-4 text-sm">2025</td>
                                    
                                    
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>