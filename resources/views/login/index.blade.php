<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - NgeKos Kuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #2196F3 0%, #00AA5B 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
        .bg-accent { position: absolute; width: 600px; height: 600px; background: rgba(255,255,255,0.1); border-radius: 50%; filter: blur(100px); z-index: 1; }
        .accent-1 { top: -200px; left: -200px; }
        .accent-2 { bottom: -200px; right: -200px; }
        .login-card { background: rgba(255,255,255,0.15); backdrop-filter: blur(20px); border-radius: 24px; border: 1px solid rgba(255,255,255,0.2); box-shadow: 0 20px 40px rgba(0,0,0,0.3); max-width: 460px; padding: 40px; z-index: 10; }
        .form-control { background: rgba(255,255,255,0.2); border: none; border-radius: 50px; padding: 14px 20px 14px 55px; color: white; height: 58px; }
        .form-control::placeholder { color: rgba(255,255,255,0.7); }
        .form-control:focus { background: rgba(255,255,255,0.3); box-shadow: 0 0 0 0.25rem rgba(0,170,91,0.3); color: white; }
        .input-group-text { background: transparent; border: none; color: white; position: absolute; left: 20px; top: 50%; transform: translateY(-50%); z-index: 5; font-size: 1.2rem; }
        .btn-login { background: #00AA5B; border: none; border-radius: 50px; padding: 15px; font-weight: 600; transition: 0.3s; }
        .btn-login:hover { background: #008a4a; transform: translateY(-3px); box-shadow: 0 15px 30px rgba(0,170,91,0.4); }
        .logo { width: 100px; height: 100px; object-fit: cover; border: 4px solid rgba(255,255,255,0.3); }
    </style>
</head>
<body>
    <div class="bg-accent accent-1"></div>
    <div class="bg-accent accent-2"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-11">
                <div class="login-card">
                    <div class="text-center mb-5">
                        <img src="{{ asset('assets/img/logoo.png') }}" class="rounded-circle shadow logo mb-4" alt="NgeKos Kuy">
                        <h2 class="text-white fw-bold fs-3">Masuk ke NgeKos Kuy</h2>
                        <p class="text-white opacity-75">Cari kos impian atau kelola kos kamu</p>
                    </div>

                    <form action="/login" method="POST">
                        @csrf
                        <div class="mb-4 position-relative">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       placeholder="Email" value="{{ old('email') }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4 position-relative">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-login btn-lg w-100 mb-3">Masuk</button>

                        <p class="text-center text-white mt-4 mb-0">
                            Pemilik kos? <a href="/login-pemilik" class="fw-bold text-white text-decoration-underline">Masuk di sini</a><br>
                            Belum punya akun? <a href="/register" class="fw-bold text-white text-decoration-underline">Daftar gratis</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>