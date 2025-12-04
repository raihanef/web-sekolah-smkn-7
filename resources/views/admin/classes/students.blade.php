<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Siswa Kelas - Admin Panel</title>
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
                    <a href="/admin/dashboard" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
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

                    <a href="/admin/classes" class="sidebar-link active flex items-center space-x-3 px-4 py-3 rounded-lg">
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
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between p-6">
                    <div>
                        <div class="flex items-center space-x-3">
                            <a href="/admin/classes" class="text-gray-600 hover:text-royal-purple">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800">
                                    {{ $class->name }}
                                </h1>

                                <p class="text-sm text-gray-600">Kelola Siswa Kelas</p>
                            </div>
                        </div>
                    </div>
                    
                    <button onclick="openAddStudentModal()" class="px-6 py-3 bg-gradient-to-r from-royal-purple to-bright-purple text-white rounded-lg font-medium hover:shadow-lg transform hover:scale-105 transition inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah Siswa
                    </button>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Class Info Card -->
                <div class="bg-gradient-to-br from-royal-purple to-bright-purple rounded-xl shadow-lg p-6 text-white mb-6">
                    <div class="grid md:grid-cols-4 gap-6">
                        <div>
                            <p class="text-light-violet text-sm mb-1">Wali Kelas</p>
                            <p class="font-semibold">
                                {{ $class->homeroomTeacher->name ?? 'Belum Ada Wali Kelas' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-light-violet text-sm mb-1">Jurusan</p>
                            <p class="font-semibold">
                                {{ $class->major->name ?? 'Tanpa Jurusan' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-light-violet text-sm mb-1">Tahun Ajaran</p>
                            <p class="font-semibold">
                                {{ $class->academic_year ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-light-violet text-sm mb-1">Total Siswa</p>
                            <p class="text-3xl font-bold">
                                {{ $class->students->count() }}
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Search
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex-1 max-w-md">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" id="search" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple" placeholder="Cari siswa..." onkeyup="searchStudent()">
                            </div>
                        </div>
                    </div>
                </div> -->

                <!-- Students Table -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gradient-to-r from-royal-purple to-bright-purple text-white">
                                <tr>
                                    <!-- <th class="px-6 py-4 text-left text-sm font-semibold">
                                        <input type="checkbox" class="w-4 h-4 rounded border-white" onchange="toggleSelectAll(this)">
                                    </th> -->
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Foto</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">NIS</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Nama</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Jenis Kelamin</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Kontak</th>
                                    <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($class->students as $student)
                                    <!-- <tr class="hover:bg-soft-white transition student-row">
                                        {{-- Checkbox --}} -->
                                        <!-- <td class="px-6 py-4">
                                            <input type="checkbox"
                                                class="w-4 h-4 rounded border-gray-300 student-checkbox"
                                                value="{{ $student->id }}">
                                        </td> -->

                                        {{-- Foto --}}
                                        <td class="px-6 py-4">
                                            <img src="{{ $student->photo ? asset('storage/' . $student->photo) : 'https://via.placeholder.com/60/8E2DE2/FFFFFF?text=S' }}"
                                                alt="{{ $student->name }}"
                                                class="w-12 h-12 rounded-full object-cover">
                                        </td>

                                        {{-- NIS --}}
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-medium text-gray-900 student-nis">
                                                {{ $student->nis }}
                                            </p>
                                        </td>

                                        {{-- Nama + Email --}}
                                        <td class="px-6 py-4">
                                            <p class="font-semibold text-gray-800 student-name">
                                                {{ $student->name }}
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                {{ $student->email ?? '-' }}
                                            </p>
                                        </td>

                                        {{-- Jenis Kelamin --}}
                                        <td class="px-6 py-4">
                                            @if($student->gender === 'L')
                                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                                    Laki-laki
                                                </span>
                                            @elseif($student->gender === 'P')
                                                <span class="px-3 py-1 bg-pink-100 text-pink-700 rounded-full text-xs font-medium">
                                                    Perempuan
                                                </span>
                                            @else
                                                <span class="text-sm text-gray-600">-</span>
                                            @endif
                                        </td>

                                        {{-- Kontak --}}
                                        <td class="px-6 py-4">
                                            <p class="text-sm text-gray-600">
                                                {{ $student->phone ?? '-' }}
                                            </p>
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-center space-x-2">
                                                <!-- <button class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Detail">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                </button> -->

                                                <button 
                                                    onclick="confirmRemove({{ $student->id }}, '{{ $student->name }}')" 
                                                    class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition"
                                                    title="Hapus dari Kelas">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>

                                                <form id="remove-form-{{ $student->id }}"
                                                    action="{{ route('admin.classes.students.remove', [$class->id, $student->id]) }}"
                                                    method="POST" class="hidden">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-6 text-gray-500">
                                            Belum ada siswa di kelas ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <!-- Bulk Actions -->
                    <div id="bulk-actions" class="hidden bg-light-violet/20 border-t-2 border-bright-purple px-6 py-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">
                                <span id="selected-count" class="font-bold text-royal-purple">0</span> siswa dipilih
                            </span>
                            <button onclick="bulkRemove()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition inline-flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Hapus Terpilih
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Student Modal -->
    <div id="add-student-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
        
        <form id="add-student-form"
              action="{{ route('admin.classes.students.store', $class->id) }}"
              method="POST">
            @csrf
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-royal-purple to-bright-purple p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold">Tambah Siswa ke Kelas</h3>
                        <p class="text-light-violet text-sm mt-1">
                            Pilih siswa yang akan ditambahkan ke kelas {{ $class->name }}
                        </p>
                    </div>
                    <button type="button" onclick="closeAddStudentModal()" class="text-white hover:text-light-violet transition">
                        ...
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-240px)]">
                <!-- Search -->
                <div class="mb-6">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" id="modal-search" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple" placeholder="Cari siswa yang belum ada di kelas..." onkeyup="searchAvailableStudents()">
                    </div>
                </div>

                <!-- Filter -->
                <div class="mb-6 flex space-x-3">
                    <select id="modal-filter-major"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple"
                        onchange="applyModalFilters()">
                    <option value="">Semua Jurusan</option>
                    <option value="Teknik Komputer dan Jaringan">TKJ</option>
                    <option value="Rekayasa Perangkat Lunak">RPL</option>
                    <option value="Multimedia">Multimedia</option>
                </select>


                    <select id="modal-filter-year"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple"
                            onchange="applyModalFilters()">
                        <option value="">Semua Angkatan</option>
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                    </select>
                </div>


                <!-- Available Students List -->
                <div class="space-y-3">
                    <p class="font-semibold text-gray-700 mb-3">Siswa yang Tersedia</p>

                    @forelse($availableStudents as $student)
                        <div class="flex items-center justify-between p-4 border-2 border-gray-200 rounded-lg hover:border-bright-purple transition cursor-pointer available-student"
                            data-major="{{ $student->major->name ?? '' }}"
                            data-year="{{ $student->admission_year }}">
                            <div class="flex items-center space-x-4">
                                <input type="checkbox"
                                    name="student_ids[]"
                                    value="{{ $student->id }}"
                                    class="w-5 h-5 rounded border-gray-300 available-student-checkbox">

                                <img src="{{ $student->photo ? asset('storage/'.$student->photo) : 'https://via.placeholder.com/48/6A0DAD/FFFFFF?text='.urlencode(Str::limit($student->name,2,'')) }}"
                                    alt="{{ $student->name }}"
                                    class="w-12 h-12 rounded-full object-cover">

                                <div>
                                    <p class="font-semibold text-gray-800">{{ $student->name }}</p>
                                    <p class="text-sm text-gray-600">
                                        {{ $student->nis }}
                                        @if($student->major)
                                            • {{ $student->major->name }}
                                        @endif
                                        @if($student->admission_year)
                                            • Angkatan {{ $student->admission_year }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Tidak ada siswa yang tersedia untuk ditambahkan.</p>
                    @endforelse

                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-6 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <span class="text-sm text-gray-600">
                    <span id="add-selected-count" class="font-bold text-royal-purple">0</span> siswa dipilih
                </span>
                <div class="flex space-x-3">
                    <button onclick="closeAddStudentModal()" class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button onclick="addSelectedStudents()" class="px-6 py-3 bg-gradient-to-r from-royal-purple to-bright-purple text-white rounded-lg font-medium hover:shadow-lg transition">
                        Tambahkan Siswa
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Remove Confirmation Modal -->
    <div id="remove-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl p-6 max-w-md w-full mx-4">
            <div class="flex items-center justify-center w-12 h-12 bg-red-100 rounded-full mx-auto mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Hapus dari Kelas</h3>
            <p class="text-gray-600 text-center mb-6">
                Apakah Anda yakin ingin menghapus "<span id="remove-name" class="font-semibold"></span>" dari kelas ini?
            </p>
            <div class="flex space-x-3">
                <button onclick="closeRemoveModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Batal</button>
                <button onclick="removeStudent()" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Hapus</button>
            </div>
        </div>
    </div>

    <script>
        // Search students in main table
         function searchStudent() {
        const searchValue = document.getElementById('search').value.toLowerCase();
        const rows = document.querySelectorAll('tbody .student-row');
        
        rows.forEach(row => {
            const text = row.innerText.toLowerCase(); // cek semua teks di baris
            if (text.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

        // Sort students
        function sortStudents() {
            console.log('Sort students');
        }

        // Toggle select all checkboxes
        function toggleSelectAll(checkbox) {
            const checkboxes = document.querySelectorAll('.student-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = checkbox.checked;
            });
            updateBulkActions();
        }

        // Update bulk actions visibility
        function updateBulkActions() {
            const checkboxes = document.querySelectorAll('.student-checkbox:checked');
            const bulkActions = document.getElementById('bulk-actions');
            const count = document.getElementById('selected-count');
            
            if (checkboxes.length > 0) {
                bulkActions.classList.remove('hidden');
                count.textContent = checkboxes.length;
            } else {
                bulkActions.classList.add('hidden');
            }
        }

        // Add event listeners to checkboxes
        document.querySelectorAll('.student-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });

        // Bulk remove selected students
        function bulkRemove() {
            const checkboxes = document.querySelectorAll('.student-checkbox:checked');
            if (confirm(`Hapus ${checkboxes.length} siswa dari kelas ini?`)) {
                console.log('Bulk remove students');
                checkboxes.forEach(cb => {
                    cb.closest('.student-row').remove();
                });
                updateBulkActions();
            }
        }

        // Open add student modal
        function openAddStudentModal() {
            document.getElementById('add-student-modal').classList.remove('hidden');
        }

        // Close add student modal
        function closeAddStudentModal() {
            document.getElementById('add-student-modal').classList.add('hidden');
        }

        function applyModalFilters() {
        const searchValue = document.getElementById('modal-search').value.toLowerCase();
        const majorValue  = document.getElementById('modal-filter-major').value;
        const yearValue   = document.getElementById('modal-filter-year').value;

        const students = document.querySelectorAll('.available-student');

        students.forEach(student => {
            const text  = student.textContent.toLowerCase();          // untuk search
            const major = student.dataset.major || '';                // nama jurusan
            const year  = student.dataset.year ? student.dataset.year.toString() : '';

            const matchSearch = !searchValue || text.includes(searchValue);
            const matchMajor  = !majorValue || major === majorValue;
            const matchYear   = !yearValue || year === yearValue;

            if (matchSearch && matchMajor && matchYear) {
                student.style.display = '';
            } else {
                student.style.display = 'none';
            }
        });
    }

    // Search di input modal
    function searchAvailableStudents() {
        applyModalFilters();
    }

        // Add selected students to class
        function addSelectedStudents() {
            const checked = document.querySelectorAll('.available-student-checkbox:checked');

            if (!checked.length) {
                alert('Pilih minimal 1 siswa');
                return;
            }

            document.getElementById('add-student-form').submit();
        }

        // Update add modal selected count
        document.querySelectorAll('.available-student-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const count = document.querySelectorAll('.available-student-checkbox:checked').length;
                document.getElementById('add-selected-count').textContent = count;
            });
        });


        // Confirm remove single student
        function confirmRemove(name) {
            document.getElementById('remove-name').textContent = name;
            document.getElementById('remove-modal').classList.remove('hidden');
        }

        // Close remove modal
        function closeRemoveModal() {
            document.getElementById('remove-modal').classList.add('hidden');
        }

        // Remove student from class
        function removeStudent() {
            console.log('Remove student from class');
            alert('Siswa berhasil dihapus dari kelas!');
            closeRemoveModal();
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmRemove(id, name) {
        Swal.fire({
            title: "Hapus dari Kelas?",
            text: "Yakin ingin menghapus " + name + " dari kelas ini?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#8E2DE2",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, hapus",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("remove-form-" + id).submit();

                Swal.fire({
                    title: "Berhasil!",
                    text: "Siswa berhasil dihapus dari kelas.",
                    icon: "success",
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }
</script>

</body>
</html>