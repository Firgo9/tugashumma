<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMTAK - Sistem Informasi Manajemen Tugas Kelompok</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #2218e2;
            --accent-color: #3B82F6;
            --light-bg: #dd4610;
            --text-dark: #1F2937;
            --card-border-radius: 16px;
        }

        body { 
            background-color: #ede6e2; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Outfit', sans-serif;
        }

        /* Hero Section Premium */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1e1b4b 50%, var(--accent-color) 100%);
            color: red ;
            
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 -10px 20px rgba(0,0,0,0.1);
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(circle at 80% 20%, rgba(59, 130, 246, 0.15) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .hero-section .lead {
            font-weight: 400;
            opacity: 0.9;
        }

        /* Controls (Clock & Reset) */
        .btn-reset-antrian {
            background-color: transparent; 
            border: 2px solid var(--accent-color); 
            color: #fff0f0; 
            font-weight: 700; 
            transition: all 0.3s ease;
        }

        .btn-reset-antrian:hover {
            background-color: var(--accent-color);
            color: #e6dcdc;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }

        .clock-badge {
            background-color: transparent; 
            border: 2px solid var(--accent-color); 
            color: var(--accent-color); 
            font-weight: 700; 
            font-family: monospace; 
            font-size: 1.1rem;
        }

        /* Navbar Premium */
        .custom-navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0F172A 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            animation: slideDown 0.6s cubic-bezier(0.25, 1, 0.5, 1);
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .custom-navbar .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: 1px;
            color: #d4cccc;
            transition: all 0.3s ease;
        }

        .custom-navbar .navbar-brand:hover {
            transform: scale(1.03);
            text-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
        }

        .custom-navbar .nav-link {
            position: relative;
            font-weight: 500;
            color: rgba(226, 212, 212, 0.85);
            margin: 0 6px;
            transition: all 0.3s ease;
        }

        .custom-navbar .nav-link:hover,
        .custom-navbar .nav-link.active {
            color: #e0cbcb;
        }

        /* Underline Hover Animation */
        .custom-navbar .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: var(--accent-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .custom-navbar .nav-link:hover::after,
        .custom-navbar .nav-link.active::after {
            width: 80%;
        }

        /* Card Custom */
        .custom-card {
            border: 1px solid rgba(246, 77, 20, 0.8);
            border-radius: var(--card-border-radius);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            background: #f7eeee;
        }

        .custom-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -5px rgba(30, 58, 138, 0.08), 0 10px 10px -5px rgba(30, 58, 138, 0.04);
            border-color: rgba(59, 130, 246, 0.2);
        }

        .btn-claim {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-claim:hover {
            background-color: var(--accent-color);
            color: white;
            box-shadow: 0 4px 12px rgba(185, 196, 214, 0.3);
        }

        /* Custom Table */
        .table-custom-card {
            border-radius: var(--card-border-radius);
            overflow: hidden;
            border: 1px solid rgba(230, 54, 19, 0.8);
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            background: white;
        }

        .table-custom {
            margin-bottom: 0;
        }

        .table-custom thead {
            background-color: var(--primary-color);
            color: white;
        }

        .table-custom th {
            font-weight: 600;
            padding: 16px;
            font-family: 'Outfit', sans-serif;
            letter-spacing: 0.5px;
        }

        .table-custom td {
            padding: 14px 16px;
            vertical-align: middle;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    @php
        $allTasks = \App\Models\Task::with(['project', 'assignments.user'])->get();
    @endphp

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark custom-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">SIMTASK</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ !$table ? 'active' : '' }}" href="/">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $table == 'users' ? 'active' : '' }}" href="/?table=users">users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $table == 'project' ? 'active' : '' }}" href="/?table=project">project</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $table == 'tasks' ? 'active' : '' }}" href="/?table=tasks">tasks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $table == 'task_assigment' ? 'active' : '' }}" href="/?table=task_assigment">task_assigment</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $table == 'comment' ? 'active' : '' }}" href="/?table=comment">comment</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white fw-semibold" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2" aria-labelledby="navbarDropdown" style="border-radius: 12px;">
                                <li><a class="dropdown-item py-2" href="/logout"><i class="bi bi-box-arrow-right me-2 text-danger"></i>Logout</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="bi bi-person-fill me-1"></i>Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="#" data-bs-toggle="modal" data-bs-target="#registerModal"><i class="bi bi-person-plus-fill me-1"></i>Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <div class="hero-section">
        <div class="container">
            <h1 class="display-4 mb-3">Sistem Informasi Manajemen Tugas Kelompok</h1>
            <p class="lead mb-4">Kelola tugas tim Anda secara kolaboratif, transparan, dan efisien</p>
            <div class="d-inline-block bg-white bg-opacity-10 px-4 py-2 rounded-pill mb-4 border border-white border-opacity-20">
                <span class="text-white-50 me-2">Nama Siswa:</span>
                <strong class="text-white">Firgo Noveldiansyah</strong>
            </div>
            <div>
                <button type="button" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold text-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                    <i class="bi bi-plus-circle-fill me-2"></i> Mulai Kelola Tugas
                </button>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT (Isi Halaman) -->
    <div class="container mt-5 mb-5" id="main-content">
        
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show text-center border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <strong>Sukses!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show text-center border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <strong>Gagal!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show text-center border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <strong>Gagal!</strong> Harap periksa inputan Anda:
                <ul class="mb-0 mt-2 text-start">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($table)
            <!-- TAMPILAN TABEL DATABASE (KLIK MENU NAVBAR) -->
            <div class="table-custom-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                    <h3 class="text-primary fw-bold mb-0"><i class="bi bi-database-fill me-2 text-accent"></i> Isi Tabel: {{ $table }}</h3>
                    <a href="/" class="btn btn-outline-primary rounded-pill px-4"><i class="bi bi-arrow-left me-2"></i> Kembali</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-custom">
                        <thead>
                            <tr>
                                @foreach ($columns as $key => $col)
                                    <th>{{ is_numeric($key) ? ucfirst($col) : $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tableData as $row)
                                <tr>
                                    @foreach ($columns as $key => $col)
                                        @php
                                            $actualCol = is_numeric($key) ? $col : $key;
                                        @endphp
                                        <td>
                                            @if ($actualCol == 'project_name')
                                                <span class="fw-semibold text-primary">{{ $row->project->name ?? 'N/A' }}</span>
                                            @elseif ($actualCol == 'user_name')
                                                <span class="badge bg-light text-dark border px-2 py-1"><i class="bi bi-person me-1"></i>{{ $row->user->name ?? 'N/A' }}</span>
                                            @elseif ($actualCol == 'task_name')
                                                <span class="fw-semibold">{{ $row->task->name ?? 'N/A' }}</span>
                                            @elseif ($actualCol == 'status')
                                                @if($row->$actualCol == 'completed' || $row->$actualCol == 'active')
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">{{ ucfirst($row->$actualCol) }}</span>
                                                @else
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1">{{ ucfirst($row->$actualCol) }}</span>
                                                @endif
                                            @else
                                                {{ $row->$actualCol }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($columns) }}" class="text-center text-muted py-4">Tidak ada data di tabel ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- TAMPILAN DAFTAR TUGAS UTAMA -->
            <!-- JUDUL & TOMBOL KONTROL SIMETRIS -->
            <div class="d-flex flex-column align-items-center mb-5">
                <h2 class="fw-bold mb-3 text-center text-primary">Daftar Tugas Kelompok</h2>
                <div class="d-flex justify-content-center align-items-center gap-3">
                    <div class="d-flex align-items-center px-4 py-2 rounded-pill clock-badge shadow-sm">
                        <i class="bi bi-clock-fill me-2"></i>
                        <span id="realtime-clock">00:00:00</span>
                    </div>
                    <a href="/reset-all-tasks" class="btn rounded-pill px-4 py-2 d-flex align-items-center text-decoration-none btn-reset-antrian shadow-sm">
                        <i class="bi bi-arrow-counterclockwise me-2 fw-bold"></i> Reset Antrian
                    </a>
                </div>
            </div>
            
            <div class="row">
                <!-- LOOPING DATA TUGAS -->
                @forelse ($allTasks as $task)
                    <div class="col-md-4 mb-4">
                        <div class="card custom-card shadow-sm h-100">
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="card-title fw-bold text-primary mb-1">{{ $task->name }}</h5>
                                <span class="badge bg-primary bg-opacity-10 text-primary align-self-start mb-3 border border-primary border-opacity-25 px-2 py-1" style="font-size: 0.8rem;">
                                    Proyek: {{ $task->project->name ?? 'N/A' }}
                                </span>
                                <p class="card-text mb-4 text-muted">
                                    <span class="d-block mb-1"><i class="bi bi-calendar-event me-2"></i><strong>Batas Waktu:</strong> {{ $task->due_date ? date('d M Y', strtotime($task->due_date)) : 'N/A' }}</span>
                                    <span class="d-block mb-2">
                                        <i class="bi bi-info-circle me-2"></i><strong>Status:</strong> 
                                        @if($task->status == 'completed')
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1" style="font-size: 0.75rem;">Selesai (Claimed)</span>
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1" style="font-size: 0.75rem;">Pending (Tersedia)</span>
                                        @endif
                                    </span>
                                    @if($task->description)
                                        <span class="d-block mt-3 border-top pt-2"><small>{{ $task->description }}</small></span>
                                    @endif
                                </p>
                                @if($task->status != 'completed')
                                    <a href="/claim-task/{{ $task->id }}" class="btn btn-claim w-100 mt-auto py-2">Klaim Tugas</a>
                                @else
                                    <button class="btn btn-secondary w-100 mt-auto py-2" style="border-radius: 10px;" disabled><i class="bi bi-check-circle-fill me-1"></i>Sudah Selesai</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted"><i class="bi bi-clipboard-x display-4 d-block mb-3"></i>Belum ada tugas kelompok saat ini.</p>
                    </div>
                @endforelse
            </div>
        @endif
    </div>

    <!-- FOOTER -->
    <footer class="bg-dark text-white text-center py-4 mt-auto">
        <div class="container">
            <p class="mb-1">&copy; 2026 SIMTAK oleh Firgo Noveldiansyah. All rights reserved.</p>
            <small class="text-white-50">Sistem Informasi Manajemen Tugas Kelompok - Tugas Ujian Hummatech</small>
        </div>
    </footer>

    <!-- MODAL TAMBAH TUGAS -->
    <div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-primary text-white border-0 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title fw-bold" id="addTaskModalLabel"><i class="bi bi-plus-circle-fill me-2"></i> Tambah Tugas Kelompok Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/add-task" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="task_name" class="form-label fw-semibold">Nama Tugas</label>
                            <input type="text" name="name" id="task_name" class="form-control py-2" placeholder="Ketik nama tugas..." required style="border-radius: 10px;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="project_select" class="form-label fw-semibold">Pilih Proyek</label>
                            <select name="project_id" id="project_select" class="form-select py-2" required style="border-radius: 10px;">
                                <option value="" disabled selected>Pilih proyek...</option>
                                @foreach($projects as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                                <option value="new" class="text-primary fw-bold">+ Buat Proyek Baru...</option>
                            </select>
                        </div>

                        <div class="mb-3" id="new_project_input_div" style="display: none; background-color: #f0f7ff; padding: 15px; border-radius: 10px; border: 1px dashed #3b82f6;">
                            <label for="new_project_name" class="form-label fw-semibold text-primary">Nama Proyek Baru</label>
                            <input type="text" name="new_project_name" id="new_project_name" class="form-control py-2" placeholder="Ketik nama proyek baru..." style="border-radius: 10px; background-color: #fff;">
                        </div>

                        <div class="mb-3">
                            <label for="task_desc" class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" id="task_desc" class="form-control" rows="3" placeholder="Tulis deskripsi tugas kelompok..." style="border-radius: 10px;"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="due_date" class="form-label fw-semibold">Batas Waktu (Due Date)</label>
                            <input type="date" name="due_date" id="due_date" class="form-control py-2" style="border-radius: 10px;">
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light px-4 py-2" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 py-2" style="border-radius: 10px; background-color: var(--primary-color);">Simpan Tugas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL LOGIN -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-primary text-white border-0 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title fw-bold" id="loginModalLabel"><i class="bi bi-person-fill me-2"></i> Masuk ke Akun</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/login" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="login_email" class="form-label fw-semibold">Alamat Email</label>
                            <input type="email" name="email" id="login_email" class="form-control py-2" placeholder="contoh@email.com" required style="border-radius: 10px;">
                        </div>
                        <div class="mb-3">
                            <label for="login_password" class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" id="login_password" class="form-control py-2" placeholder="Masukkan password..." required style="border-radius: 10px;">
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light px-4 py-2" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 py-2" style="border-radius: 10px; background-color: var(--primary-color);">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL DAFTAR -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-primary text-white border-0 py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title fw-bold" id="registerModalLabel"><i class="bi bi-person-plus-fill me-2"></i> Daftar Akun Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/register" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="reg_name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" id="reg_name" class="form-control py-2" placeholder="Nama lengkap Anda..." required style="border-radius: 10px;">
                        </div>
                        <div class="mb-3">
                            <label for="reg_email" class="form-label fw-semibold">Alamat Email</label>
                            <input type="email" name="email" id="reg_email" class="form-control py-2" placeholder="contoh@email.com" required style="border-radius: 10px;">
                        </div>
                        <div class="mb-3">
                            <label for="reg_password" class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" id="reg_password" class="form-control py-2" placeholder="Minimal 6 karakter..." required style="border-radius: 10px;">
                        </div>
                        <div class="mb-3">
                            <label for="reg_password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="reg_password_confirmation" class="form-control py-2" placeholder="Ulangi password..." required style="border-radius: 10px;">
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light px-4 py-2" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 py-2" style="border-radius: 10px; background-color: var(--primary-color);">Daftar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('realtime-clock').textContent = `${hours}:${minutes}:${seconds}`;
        }
        if (document.getElementById('realtime-clock')) {
            setInterval(updateClock, 1000);
            updateClock();
        }

        // Toggle New Project Input
        document.getElementById('project_select').addEventListener('change', function() {
            const newProjectDiv = document.getElementById('new_project_input_div');
            const newProjectInput = document.getElementById('new_project_name');
            if (this.value === 'new') {
                newProjectDiv.style.display = 'block';
                newProjectInput.setAttribute('required', 'required');
                newProjectInput.focus();
            } else {
                newProjectDiv.style.display = 'none';
                newProjectInput.removeAttribute('required');
            }
        });
    </script>
</body>
</html>


