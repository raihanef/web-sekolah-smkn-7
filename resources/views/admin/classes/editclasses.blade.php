<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas - Admin Panel</title>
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
        <!-- Sidebar (sama seperti sebelumnya) -->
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
                    <a href="/admin/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="/admin/news" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                        <span>Berita</span>
                    </a>

                    <a href="/admin/osis" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>Kegiatan OSIS</span>
                    </a>

                    <a href="/admin/teachers" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>Data Guru</span>
                    </a>
                    
                    <a href="/admin/students" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span>Data Siswa</span>
                    </a>
                    
                    <a href="/admin/subjects" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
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

                    <a href="/admin/classes" class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-white/20 shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span>Kelola Kelas</span>
                    </a>
                    
                    <a href="/admin/attendance" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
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
                        <h1 class="text-2xl font-bold text-gray-800">Tambah Kelas</h1>
                        <p class="text-sm text-gray-600">Buat kelas baru untuk tahun ajaran</p>
                    </div>
                    
                    <a href="/admin/classes" class="text-gray-600 hover:text-royal-purple transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </a>
                </div>
            </header>

            <!-- Form Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <div class="max-w-4xl mx-auto">
                    <form action="{{ route('admin.classes.update', $class->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Class Information -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-bright-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                Informasi Kelas
                            </h3>
                            
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Tingkat Kelas <span class="text-red-500">*</span>
                                    </label>
                                    <select name="grade" id="grade"
                                            required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple"
                                            onchange="generateClassName()">
                                        <option value="">Pilih Tingkat</option>
                                        <option value="X"   {{ old('grade', $class->grade) == 'X'   ? 'selected' : '' }}>X (Sepuluh)</option>
                                        <option value="XI"  {{ old('grade', $class->grade) == 'XI'  ? 'selected' : '' }}>XI (Sebelas)</option>
                                        <option value="XII" {{ old('grade', $class->grade) == 'XII' ? 'selected' : '' }}>XII (Duabelas)</option>
                                    </select>

                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Jurusan <span class="text-red-500">*</span>
                                    </label>
                                    <select name="major_id" id="major"
                                            required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple"
                                            onchange="generateClassName()">
                                        <option value="">Pilih Jurusan</option>
                                        @foreach($majors as $major)
                                            <option value="{{ $major->id }}"
                                                    data-code="{{ $loop->iteration == 1 ? 'TKJ' : ($loop->iteration == 2 ? 'RPL' : 'MM') }}"
                                                    {{ old('major_id', $class->major_id) == $major->id ? 'selected' : '' }}>
                                                {{ $major->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nomor Kelas <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="class_number" id="classNumber" required min="1" max="10" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple" placeholder="1" onchange="generateClassName()">
                                    <p class="text-xs text-gray-500 mt-1">Contoh: 1, 2, 3</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nama Kelas (Auto) <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="name" id="className" required readonly class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-700 font-semibold" placeholder="XII TKJ 1">
                                    <p class="text-xs text-gray-500 mt-1">Otomatis terisi</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Tahun Ajaran <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="academic_year" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple" placeholder="2024/2025" value="{{ old('academic_year', $class->academic_year) }}">
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Kapasitas Maksimal
                                    </label>
                                    <input type="number" name="max_capacity" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-bright-purple" placeholder="32" value="32">
                                    <p class="text-xs text-gray-500 mt-1">Jumlah maksimal siswa</p>
                                </div>
                            </div>
                        </div>

                        <!-- Homeroom Teacher -->
                        <div class="bg-white rounded-xl shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-bright-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Wali Kelas
                            </h3>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Pilih Wali Kelas <span class="text-red-500">*</span>
                                </label>
                                <select name="homeroom_teacher_id" required ... onchange="showTeacherPreview(this)">
                                    <option value="">Pilih Guru</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}"
                                            {{ old('homeroom_teacher_id', $class->homeroom_teacher_id) == $teacher->id ? 'selected' : '' }}>
                                            {{ $teacher->name }}
                                            @if($teacher->major)
                                                - {{ $teacher->major->name }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>


                                <p class="text-xs text-gray-500 mt-2">Guru yang akan bertanggung jawab sebagai wali kelas</p>
                            </div>

                            <!-- Teacher Preview -->
                            <div id="teacher-preview" class="hidden mt-6 p-4 bg-light-violet/20 rounded-lg border border-light-violet">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-royal-purple to-bright-purple rounded-full flex items-center justify-center text-white font-bold text-xl">
                                        G
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800" id="teacher-name">Nama Guru</p>
                                        <p class="text-sm text-gray-600" id="teacher-subject">Bidang Keahlian</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Preview -->
                        <div id="class-preview" class="hidden bg-gradient-to-br from-light-violet/30 to-soft-violet/20 rounded-xl shadow-sm p-6 border-2 border-bright-purple">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Preview Kelas</h3>
                            <div class="bg-white p-6 rounded-lg">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h4 class="text-2xl font-bold text-royal-purple" id="preview-name">XII TKJ 1</h4>
                                        <p class="text-gray-600" id="preview-major">Teknik Komputer & Jaringan</p>
                                    </div>
                                    <span class="px-3 py-1 bg-orange-100 text-orange-600 rounded-full text-sm font-semibold" id="preview-grade">XII</span>
                                </div>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Wali Kelas:</strong> <span id="preview-teacher">-</span></p>
                                    <p><strong>Tahun Ajaran:</strong> <span id="preview-year">2024/2025</span></p>
                                    <p><strong>Kapasitas:</strong> <span id="preview-capacity">32</span> siswa</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between bg-white rounded-xl shadow-sm p-6">
                            <a href="/admin/classes" class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">
                                Batal
                            </a>
                            
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-royal-purple to-bright-purple text-white rounded-lg font-medium hover:shadow-lg transform hover:scale-105 transition">
                                Simpan Kelas
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script>
        function generateClassName() {
            const grade = document.getElementById('grade').value;
            const majorSelect = document.getElementById('major');
            const classNumber = document.getElementById('classNumber').value;
            const classNameInput = document.getElementById('className');
            
            if (grade && majorSelect.value && classNumber) {
                const majorCode = majorSelect.options[majorSelect.selectedIndex].getAttribute('data-code');
                const majorName = majorSelect.options[majorSelect.selectedIndex].text;
                const className = `${grade} ${majorCode} ${classNumber}`;
                classNameInput.value = className;
                
                // Update preview
                document.getElementById('preview-name').textContent = className;
                document.getElementById('preview-major').textContent = majorName;
                document.getElementById('preview-grade').textContent = grade;
                document.getElementById('class-preview').classList.remove('hidden');
            }
        }

        function showTeacherPreview(select) {
            const preview = document.getElementById('teacher-preview');
            if (select.value) {
                const text = select.options[select.selectedIndex].text;
                const parts = text.split(' - ');
                document.getElementById('teacher-name').textContent = parts[0];
                document.getElementById('teacher-subject').textContent = parts[1] || 'Guru';
                document.getElementById('preview-teacher').textContent = parts[0];
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
                document.getElementById('preview-teacher').textContent = '-';
            }
        }

        // Update preview on capacity change
        document.querySelector('input[name="max_capacity"]').addEventListener('input', function() {
            document.getElementById('preview-capacity').textContent = this.value || '32';
        });

        // Update preview on academic year change
        document.querySelector('input[name="academic_year"]').addEventListener('input', function() {
            document.getElementById('preview-year').textContent = this.value || '2024/2025';
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Kelas sudah ada!',
            text: '{{ $errors->first() }}',
            confirmButtonColor: '#8E2DE2'
        });
    </script>
    @endif

</body>
</html>