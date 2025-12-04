<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Admin Panel</title>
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
                    
                    <a href="/admin/students" class="sidebar-link active flex items-center space-x-3 px-4 py-3 rounded-lg">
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
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between p-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Data Siswa</h1>
                        <p class="text-sm text-gray-600">Kelola data siswa sekolah</p>
                    </div>
                    
                    <a href="{{ route('admin.students.create') }}"
                        class="px-6 py-3 bg-gradient-to-r from-royal-purple to-bright-purple text-white rounded-lg font-medium hover:shadow-lg transform hover:scale-105 transition inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Tambah Siswa
                        </a>

                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Stats Cards -->
                <!-- <div class="grid md:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Total Siswa</p>
                                <p class="text-2xl font-bold text-gray-800">1,234</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-br from-royal-purple to-bright-purple rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Laki-laki</p>
                                <p class="text-2xl font-bold text-gray-800">687</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Perempuan</p>
                                <p class="text-2xl font-bold text-gray-800">547</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-pink-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Angkatan 2025</p>
                                <p class="text-2xl font-bold text-gray-800">456</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div> -->

                <!-- Search & Filter -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex-1 max-w-md">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" id="search" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple" placeholder="Cari siswa (NIS/Nama)..." onkeyup="searchStudent()">
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3">
                            <select id="filter-major" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple" onchange="filterStudents()">
                                <option value="">Semua Jurusan</option>
                                <option value="Teknik Komputer dan Jaringan">TKJ</option>
                                <option value="Rekayasa Perangkat Lunak">RPL</option>
                                <option value="Multimedia">Multimedia</option>
                            </select>

                            <select id="filter-year" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple" onchange="filterStudents()">
                                <option value="">Semua Angkatan</option>
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                            </select>
                            
                           
                        </div>
                    </div>
                </div>

                <!-- Students Table -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gradient-to-r from-royal-purple to-bright-purple text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Foto</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">NIS</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Nama</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Jurusan</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Kelas</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Angkatan</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Kontak</th>
                                    <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
    @forelse($students as $student)
        <tr class="hover:bg-soft-white transition student-row"
            data-major="{{ $student->major->name ?? '' }}"
            data-year="{{ $student->admission_year }}">
            
            <!-- Foto -->
            <td class="px-6 py-4">
                <img src="{{ $student->photo ? asset('storage/' . $student->photo) : 'https://via.placeholder.com/60/8E2DE2/FFFFFF?text=S' }}"
                     alt="{{ $student->name }}"
                     class="w-12 h-12 rounded-full object-cover">
            </td>

            <!-- NIS -->
            <td class="px-6 py-4">
                <p class="text-sm font-medium text-gray-900 student-nis">{{ $student->nis }}</p>
            </td>

            <!-- Nama + Gender -->
            <td class="px-6 py-4">
                <p class="font-semibold text-gray-800 student-name">{{ $student->name }}</p>
                <p class="text-sm text-gray-500">{{ $student->gender }}</p>
            </td>

            <!-- Jurusan -->
            <td class="px-6 py-4">
                <span class="px-3 py-1 bg-light-violet/50 text-royal-purple rounded-full text-xs font-medium">
                    {{ $student->major->name ?? 'Belum Ada Jurusan' }}
                </span>
            </td>

            <!-- Kelas (sementara kosong karena kamu belum punya tabel kelas) -->
            <td class="px-6 py-4">
                <p class="text-sm text-gray-700">{{ $student->classes->first()->name ?? '-' }}</p>
            </td>

            <!-- Angkatan -->
            <td class="px-6 py-4">
                <p class="text-sm text-gray-700">{{ $student->admission_year }}</p>
            </td>

            <!-- Kontak -->
            <td class="px-6 py-4">
                <p class="text-sm text-gray-600">{{ $student->phone ?? '-' }}</p>
            </td>

            <!-- Aksi -->
            <td class="px-6 py-4">
                <div class="flex items-center justify-center space-x-2">
                    
                    <!-- Detail -->
                    <a href="#" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Detail">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </a>

                    <!-- Edit -->
                    <a href="{{ route('admin.students.edit', $student->id) }}"
                       class="p-2 text-bright-purple hover:bg-light-violet/20 rounded-lg transition"
                       title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>

                    <!-- Hapus -->
                    <button 
                        onclick="confirmDelete({{ $student->id }}, '{{ $student->name }}')" 
                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition"
                        title="Hapus">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4
                                    a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>

                    <form id="delete-form-{{ $student->id }}"
                        action="{{ route('admin.students.destroy', $student->id) }}"
                        method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>


                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center py-6 text-gray-500">
                Belum ada data siswa.
            </td>
        </tr>
    @endforelse
</tbody>
</table>
<script>
    function applyStudentFilters() {
        const searchValue = document.getElementById('search').value.toLowerCase();
        const majorValue  = document.getElementById('filter-major').value;
        const yearValue   = document.getElementById('filter-year').value;

        const rows = document.querySelectorAll('.student-row');

        rows.forEach(row => {
            const nis   = row.querySelector('.student-nis').textContent.toLowerCase();
            const name  = row.querySelector('.student-name').textContent.toLowerCase();
            const major = row.dataset.major || '';
            const year  = row.dataset.year || '';

            const matchSearch = !searchValue || nis.includes(searchValue) || name.includes(searchValue);
            const matchMajor  = !majorValue || major === majorValue;
            const matchYear   = !yearValue || year === yearValue;

            if (matchSearch && matchMajor && matchYear) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function searchStudent() {
        applyStudentFilters();
    }

    function filterStudents() {
        applyStudentFilters();
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Siswa?',
            text: "Yakin ingin hapus " + name + "? Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#8E2DE2',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();

                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data siswa berhasil dihapus.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }
</script>

</body>
</html>
