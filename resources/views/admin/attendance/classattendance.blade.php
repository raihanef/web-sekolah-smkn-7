<!-- classattendance.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Siswa - Admin Panel</title>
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
        .class-card {
            transition: all 0.3s;
        }
        .class-card:hover {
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

                    <a href="/admin/osis-activities" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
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

                    <a href="/admin/classes" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span>Kelola Kelas</span>
                    </a>
                    
                    <a href="/admin/attendance" class="sidebar-link active flex items-center space-x-3 px-4 py-3 rounded-lg">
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
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.attendance.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition" title="Kembali ke Pilih Kelas">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Absensi: {{ $class->name }}</h1>
                            <p class="text-sm text-gray-600">{{ $class->major->name ?? '-' }} • {{ $class->students->count() }} Siswa</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-sm text-gray-600">{{ date('d F Y') }}</span>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6">
            

                <!-- Filter Section -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <div class="grid md:grid-cols-4 gap-4">
                        

                        

                        
                    </div>

                    <div class="flex items-center justify-between mt-4 pt-4 border-t">
                        <div class="flex items-center space-x-3">
                            
                            <button onclick="resetFilter()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                                Reset
                            </button>
                        </div>

                        <a href="{{ route('admin.attendance.history') }}"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition inline-flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                History Absensi
                            </a>
                    </div>
                </div>

                <!-- Attendance Table -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gradient-to-r from-royal-purple to-bright-purple text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Tanggal</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Siswa</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Kelas</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Mata Pelajaran</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Waktu</th>
                                    <th class="px-6 py-4 text-center text-sm font-semibold">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold">Keterangan</th>
                                    <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
    @foreach($students as $idx => $student)
        @php
            // ambil raw record (bisa null, model, atau collection)
            $recordRaw = $attendanceRecords->get($student->id);

            // normalisasi: pastikan $studentRecords selalu Collection
            if ($recordRaw instanceof \Illuminate\Support\Collection) {
                $studentRecords = $recordRaw;
            } elseif ($recordRaw) {
                $studentRecords = collect([$recordRaw]);
            } else {
                $studentRecords = collect();
            }

            // ambil record terbaru berdasarkan attendance_date (jika ada)
            $lastRecord = $studentRecords->sortByDesc('attendance_date')->first();

            // default schedule id (dari lastRecord jika ada, else first schedule)
            $selectedScheduleId = $lastRecord ? $lastRecord->schedule_id : ($allSchedules->first()->id ?? null);

            // cari schedule object yang sesuai
            $selectedSchedule = $allSchedules->firstWhere('id', $selectedScheduleId);
            $subjectName = $selectedSchedule ? optional($selectedSchedule->subject)->name : '-';
            $teacherName = $selectedSchedule ? optional($selectedSchedule->teacher)->name : '-';
            $startTime   = $selectedSchedule ? (\Carbon\Carbon::parse($selectedSchedule->start_time)->format('H:i')) : '-';
            $endTime     = $selectedSchedule ? (\Carbon\Carbon::parse($selectedSchedule->end_time)->format('H:i')) : '-';
        @endphp

        <tr class="hover:bg-soft-white transition attendance-row"
            data-class="{{ $class->name }}"
            data-subject="{{ $subjectName }}"
            data-status="{{ $lastRecord->status ?? 'Hadir' }}">

            <td class="px-6 py-4">
                <p class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</p>
            </td>

            <td class="px-6 py-4">
                <div class="flex items-center space-x-3">
                    <img src="{{ $student->photo ? asset('storage/' . $student->photo) : 'https://via.placeholder.com/40/8E2DE2/FFFFFF?text=ST' }}" alt="Student" class="w-10 h-10 rounded-full">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $student->name }}</p>
                        <p class="text-xs text-gray-500">{{ $student->nis }}</p>
                    </div>
                </div>
            </td>

            <td class="px-6 py-4">
                <p class="text-sm text-gray-700">{{ $class->name }}</p>
            </td>

            <td class="px-6 py-4">
                <select name="records[{{ $idx }}][schedule_id]"
                        onchange="onScheduleChange(this, {{ $idx }})"
                        data-idx="{{ $idx }}"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm w-full schedule-select">
                    @if($allSchedules->isEmpty())
                        <option value="">-- Belum ada jadwal untuk kelas ini --</option>
                    @else
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($allSchedules as $sched)
                            <option value="{{ $sched->id }}"
                                data-start="{{ $sched->start_time ?? '' }}"
                                data-end="{{ $sched->end_time ?? '' }}"
                                data-subject="{{ optional($sched->subject)->name ?? '-' }}"
                                data-teacher="{{ optional($sched->teacher)->name ?? '' }}"
                                {{ ($sched->id == ($selectedSchedule->id ?? null)) ? 'selected' : '' }}>
                                {{ optional($sched->subject)->name ?? '-' }}
                                ({{ $sched->start_time ? \Carbon\Carbon::parse($sched->start_time)->format('H:i') : '-' }} - {{ $sched->end_time ? \Carbon\Carbon::parse($sched->end_time)->format('H:i') : '-' }})
                                @if(optional($sched->teacher)->name) - {{ optional($sched->teacher)->name }} @endif
                            </option>
                        @endforeach
                    @endif
                </select>

                <p class="text-xs text-gray-500 mt-2 schedule-meta" id="schedule-meta-{{ $idx }}">
                    {{ $selectedSchedule ? (optional($selectedSchedule->subject)->name . ($selectedSchedule->teacher ? ' • ' . optional($selectedSchedule->teacher)->name : '')) : '-' }}
                </p>
            </td>

            <td class="px-6 py-4">
                <p class="text-sm text-gray-700 time-field" id="time-{{ $idx }}">
                    {{ $selectedSchedule ? ($startTime . ' - ' . $endTime) : '-' }}
                </p>
            </td>

            <td class="px-6 py-4">
                <div class="flex justify-center">
                    <select name="records[{{ $idx }}][status]" class="px-3 py-1 border-2 border-gray-300 rounded-lg text-xs font-medium status-select" onchange="updateStatus(this, {{ $idx }})">
                        <option value="Hadir" {{ ($lastRecord && $lastRecord->status == 'Hadir') ? 'selected' : '' }}>Hadir</option>
                        <option value="Izin"  {{ ($lastRecord && $lastRecord->status == 'Izin') ? 'selected' : '' }}>Izin</option>
                        <option value="Sakit" {{ ($lastRecord && $lastRecord->status == 'Sakit') ? 'selected' : '' }}>Sakit</option>
                        <option value="Alpa"  {{ ($lastRecord && $lastRecord->status == 'Alpa') ? 'selected' : '' }}>Alpa</option>
                    </select>
                </div>
            </td>

            <td class="px-6 py-4">
                <input type="text" name="records[{{ $idx }}][notes]" value="{{ $lastRecord->notes ?? '' }}" class="w-full px-3 py-1 text-sm border border-gray-300 rounded-lg" placeholder="Tambah keterangan...">
                <input type="hidden" name="records[{{ $idx }}][student_id]" value="{{ $student->id }}">
                <input type="hidden" name="records[{{ $idx }}][attendance_date]" value="{{ $date }}">
            </td>

            <td class="px-6 py-4">
                <button type="button" onclick="saveSingle({{ $idx }})" class="px-4 py-2 bg-green-600 text-white rounded-lg text-xs">Simpan</button>
            </td>
        </tr>
    @endforeach
</tbody>

                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Update status color when changed
        function updateStatus(selectElement, id) {
            const status = selectElement.value;
            selectElement.className = 'px-3 py-1 border-2 rounded-lg text-xs font-medium focus:outline-none focus:ring-2 focus:ring-bright-purple status-select';
            
            if (status === 'Hadir') {
                selectElement.classList.add('border-green-300', 'bg-green-50', 'text-green-700');
            } else if (status === 'Izin') {
                selectElement.classList.add('border-blue-300', 'bg-blue-50', 'text-blue-700');
            } else if (status === 'Sakit') {
                selectElement.classList.add('border-yellow-300', 'bg-yellow-50', 'text-yellow-700');
            } else if (status === 'Alpa') {
                selectElement.classList.add('border-red-300', 'bg-red-50', 'text-red-700');
            }
        }

        // Initialize status colors on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.status-select').forEach(select => {
                updateStatus(select, 0);
            });
        });

        function updateNotes(input, id) {
            console.log(`Notes updated for ID ${id}: ${input.value}`);
        }

        function saveAttendance(id) {
            // Simulate save
            alert(`Absensi untuk ID ${id} berhasil disimpan!`);
        }

        function filterAttendance() {
            const filterClass = document.getElementById('filter-class').value.toLowerCase();
            const filterSubject = document.getElementById('filter-subject').value.toLowerCase();
            const filterStatus = document.getElementById('filter-status').value.toLowerCase();
            
            const rows = document.querySelectorAll('.attendance-row');
            
            rows.forEach(row => {
                const rowClass = row.getAttribute('data-class').toLowerCase();
                const rowSubject = row.getAttribute('data-subject').toLowerCase();
                const rowStatus = row.getAttribute('data-status').toLowerCase();
                
                const classMatch = !filterClass || rowClass.includes(filterClass);
                const subjectMatch = !filterSubject || rowSubject.includes(filterSubject);
                const statusMatch = !filterStatus || rowStatus === filterStatus;
                
                if (classMatch && subjectMatch && statusMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function resetFilter() {
            document.getElementById('filter-date').value = '2025-11-23';
            document.getElementById('filter-class').value = '';
            document.getElementById('filter-subject').value = '';
            document.getElementById('filter-status').value = '';
            
            document.querySelectorAll('.attendance-row').forEach(row => {
                row.style.display = '';
            });
        }

        function updateScheduleInfo(select, row) {
    const teacher = select.options[select.selectedIndex].dataset.teacher || '-';
    const start   = select.options[select.selectedIndex].dataset.start || '';
    const end     = select.options[select.selectedIndex].dataset.end || '';

    document.getElementById('teacher-' + row).textContent = teacher;

    if (start && end) {
        document.getElementById('time-' + row).textContent =
            start.substring(0,5) + " - " + end.substring(0,5);
    } else {
        document.getElementById('time-' + row).textContent = '-';
    }
}

 window.ALL_SCHEDULES = @json($allSchedules);

function onScheduleChange(selectEl, idx) {
    const option = selectEl.options[selectEl.selectedIndex];
    const start = option ? (option.getAttribute('data-start') || '') : '';
    const end   = option ? (option.getAttribute('data-end') || '') : '';
    const subject = option ? (option.getAttribute('data-subject') || '-') : '-';
    const teacher = option ? (option.getAttribute('data-teacher') || '') : '';

    // update waktu
    const timeEl = document.getElementById('time-' + idx);
    if (timeEl) {
        timeEl.textContent = (start && end) ? formatTime(start) + ' - ' + formatTime(end) : '-';
    }

    // update meta (subject • teacher)
    const meta = document.getElementById('schedule-meta-' + idx);
    if (meta) {
        meta.textContent = subject + (teacher ? ' • ' + teacher : '');
    }
}

function formatTime(t) {
    if (!t) return '-';
    // t kemungkinan "07:30:00" atau "07:30"
    return t.length > 5 ? t.substr(0,5) : t;
}

// update warna status sama seperti sebelum
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.status-select').forEach(select => {
        updateStatus(select, 0);
    });
});

    </script>
    <script>
function onScheduleChange(selectEl, idx) {
    // ambil option terpilih
    const opt = selectEl.options[selectEl.selectedIndex];
    if (!opt) return;

    const subject = opt.dataset.subject || '-';
    const teacher = opt.dataset.teacher || '';
    const start   = opt.dataset.start ? formatTime(opt.dataset.start) : '-';
    const end     = opt.dataset.end ? formatTime(opt.dataset.end) : '-';

    // update meta text
    const metaEl = document.getElementById('schedule-meta-' + idx);
    if (metaEl) {
        metaEl.textContent = subject + (teacher ? ' • ' + teacher : '');
    }

    // update time text
    const timeEl = document.getElementById('time-' + idx);
    if (timeEl) {
        timeEl.textContent = (start !== '-' && end !== '-') ? (start + ' - ' + end) : '-';
    }
}

// helper: format hh:mm:ss or hh:mm to hh:mm
function formatTime(t) {
    if (!t) return '-';
    // jika format 'HH:MM:SS', potong ke HH:MM
    const parts = t.split(':');
    if (parts.length >= 2) {
        return parts[0].padStart(2, '0') + ':' + parts[1].padStart(2, '0');
    }
    return t;
}
</script>
<script>
/* --- helper: ambil value dari baris berdasarkan idx (menggunakan input per-row) --- */
function readRowValues(idx) {
    const row = document.querySelectorAll('.attendance-row')[idx];
    if (!row) return null;

    const scheduleSelect = row.querySelector('select[name="records['+idx+'][schedule_id]"]');
    const statusSelect   = row.querySelector('select[name="records['+idx+'][status]"]');
    const notesInput     = row.querySelector('input[name="records['+idx+'][notes]"]');
    const studentHidden  = row.querySelector('input[name="records['+idx+'][student_id]"]');
    const dateInputRow   = row.querySelector('input[name="records['+idx+'][attendance_date]"]');

    return {
        schedule_id: scheduleSelect ? scheduleSelect.value : null,
        status: statusSelect ? statusSelect.value : null,
        notes: notesInput ? notesInput.value : null,
        student_id: studentHidden ? studentHidden.value : null,
        attendance_date: dateInputRow ? dateInputRow.value : null,
        // references to DOM nodes for resetting later
        dom: { row, scheduleSelect, statusSelect, notesInput }
    };
}

/* --- main: save single record, lalu reset row agar bisa disimpan lagi --- */
function saveSingle(idx) {
    const row = document.querySelectorAll('.attendance-row')[idx];
    const studentId = row.querySelector('input[name="records['+idx+'][student_id]"]').value;
    const scheduleId = row.querySelector('select[name="records['+idx+'][schedule_id]"]').value;
    const status = row.querySelector('select[name="records['+idx+'][status]"]').value;
    const notes = row.querySelector('input[name="records['+idx+'][notes]"]').value;
    const date = row.querySelector('input[name="records['+idx+'][attendance_date]"]').value;

    if (!scheduleId) return alert('Pilih mata pelajaran dulu.');
    if (!date) return alert('Tanggal absen tidak ditemukan.');

    fetch("{{ route('admin.attendance.storeSingle', $class->id) }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            student_id: studentId,
            schedule_id: scheduleId,
            attendance_date: date,
            status: status,
            notes: notes
        })
    })
    .then(res => res.json())
    .then(json => {
        if (json.status === 'success') {
            showTempToast('Absensi tersimpan');
            // reset kecil di UI supaya bisa disimpan lagi: kosongkan notes, biarkan schedule tetap
            row.querySelector('input[name="records['+idx+'][notes]"]').value = '';
            // jika mau, bisa set status kembali ke default
            row.querySelector('select[name="records['+idx+'][status]"]').value = 'Hadir';
            updateStatus(row.querySelector('select[name="records['+idx+'][status]"]'), idx);
        } else {
            alert('Error: ' + JSON.stringify(json.errors || json));
        }
    })
    .catch(e => {
        console.error(e);
        alert('Terjadi kesalahan. Cek console/network.');
    });
}


/* small helper toast */
function showTempToast(message) {
    // simple alert alternatif; bisa ganti SweetAlert2 atau Toast custom
    const el = document.createElement('div');
    el.textContent = message;
    el.style.position = 'fixed';
    el.style.right = '20px';
    el.style.bottom = '20px';
    el.style.background = '#10B981';
    el.style.color = '#fff';
    el.style.padding = '10px 14px';
    el.style.borderRadius = '8px';
    el.style.boxShadow = '0 6px 20px rgba(16,185,129,0.2)';
    el.style.zIndex = 9999;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 1800);
}
</script>

</body>
</html>
