<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Course - KursusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --pink:       #d6336c;   /* pink magenta utama */
            --pink-bright:#e91e63;   /* pink magenta terang */
            --pink-dark:  #b02a5b;   /* pink magenta gelap */
            --pink-deeper:#8c1f47;
            --pink-light: #fce7f3;
        }
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            /* GRADIENT PINK MAGENTA MURNI — tanpa ungu */
            background: linear-gradient(160deg,
                var(--pink-bright) 0%,
                var(--pink) 45%,
                var(--pink-dark) 100%);
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 40px 20px;
        }

        .wrap { width: 100%; max-width: 560px; }

        .page-title {
            color: #fff;
            text-align: center;
            font-weight: 800;
            font-size: 1.7rem;
            margin-bottom: 6px;
            text-shadow: 0 2px 8px rgba(140, 31, 71, .35);
        }
        .page-subtitle {
            color: var(--pink-light);
            text-align: center;
            font-size: .9rem;
            margin-bottom: 26px;
        }

        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 18px 45px rgba(140, 31, 71, .35);
        }

        .form-card label {
            font-weight: 600;
            color: var(--pink);          /* label pink magenta, bukan merah */
            margin-bottom: 6px;
            font-size: .92rem;
        }
        .required::after { content: ' *'; color: var(--pink); }

        .form-control, .form-select {
            border: 1px solid #f3c9db;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: .95rem;
            color: #333;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px var(--pink-light);
            outline: none;
        }
        .form-select option { color: #333; }

        .hint { color: #9aa0a6; font-size: .78rem; margin-top: 5px; }
        .form-error { color: var(--pink-dark); font-size: .8rem; margin-top: 4px; }

        .btn-daftar {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 13px;
            margin-top: 8px;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: .5px;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, var(--pink-bright), var(--pink-dark));
            transition: .2s;
        }
        .btn-daftar:hover {
            background: linear-gradient(135deg, var(--pink), var(--pink-deeper));
            transform: translateY(-1px);
        }

        .login-note {
            text-align: center;
            color: var(--pink-light);
            font-size: .82rem;
            margin-top: 20px;
        }
        .login-note a { color: #fff; font-weight: 600; text-decoration: underline; }

        .alert-flash {
            border-radius: 10px;
            padding: 12px 16px;
            font-size: .9rem;
            margin-bottom: 16px;
        }
        .alert-ok  { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-err { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    </style>
</head>
<body>

<div class="wrap">
    <h1 class="page-title">Form Pendaftaran Course</h1>
    <p class="page-subtitle">Terbuka untuk umum — tidak perlu login.</p>

    @if (session('success'))
        <div class="alert-flash alert-ok"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert-flash alert-err"><i class="bi bi-exclamation-triangle"></i> {{ session('error') }}</div>
    @endif

    <div class="form-card">
        <form method="POST" action="{{ route('public.register.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- Course --}}
            <div class="mb-3">
                <label class="required">Course yang Dipilih</label>
                <select name="course_id" class="form-select" required>
                    <option value="">-- Pilih Course --</option>
                    @forelse($courses as $course)
                        <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @empty
                        <option value="" disabled>Belum ada course tersedia</option>
                    @endforelse
                </select>
                @error('course_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            {{-- Nama --}}
            <div class="mb-3">
                <label class="required">Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                       placeholder="Nama sesuai identitas" value="{{ old('name') }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label class="required">Email</label>
                <input type="email" name="email" class="form-control"
                       placeholder="nama@email.com" value="{{ old('email') }}" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            {{-- No HP --}}
            <div class="mb-3">
                <label class="required">No. HP</label>
                <input type="text" name="no_hp" class="form-control"
                       placeholder="Contoh: 081234567890" value="{{ old('no_hp') }}" required>
                @error('no_hp') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            {{-- Foto --}}
            <div class="mb-3">
                <label class="required">Foto Participant</label>
                <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
                <div class="hint">Format: JPG / JPEG / PNG / WEBP. Maksimal 2 MB.</div>
                @error('photo') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-daftar">DAFTAR SEKARANG</button>
        </form>
    </div>

    <p class="login-note">Staff? <a href="{{ route('login') }}">Login di sini</a></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>