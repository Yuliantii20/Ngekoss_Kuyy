<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - NgeKos Kuy</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #2196F3 0%, #00AA5B 100%);
        min-height: 100vh;
        padding: 20px 0;
    }

    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
    }

    .register-card {
        background: linear-gradient(
            145deg,
            rgba(255, 255, 255, 0.95),
            rgba(245, 255, 250, 0.95)
        );
        border-radius: 30px;
        padding: 50px 40px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.18);
    }

    .logo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    h2 {
        color: #222;
        font-weight: 700;
        position: relative;
    }

    h2::after {
        content: '';
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #2196F3, #00AA5B);
        display: block;
        margin: 12px auto 0;
        border-radius: 10px;
    }

    p {
        color: #555;
        font-size: 14px;
        margin-top: 10px;
    }

    label {
        color: #333;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .form-select,
    .form-control {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 50px;
        border: 1px solid #ddd;
        height: 58px;
        color: #333;
        padding-left: 55px;
        transition: 0.3s ease;
    }

    .form-select {
        padding-left: 20px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #00AA5B;
        box-shadow: 0 0 0 4px rgba(0, 170, 91, 0.15);
    }

    .form-control::placeholder {
        color: #aaa;
    }

    .input-group-text {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #00AA5B;
        font-size: 1.3rem;
        z-index: 5;
    }

    .btn-register {
        background: linear-gradient(135deg, #00AA5B, #2196F3);
        border-radius: 50px;
        padding: 16px;
        font-weight: 600;
        color: white;
        border: none;
        transition: 0.3s ease;
        box-shadow: 0 12px 25px rgba(0, 170, 91, 0.35);
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 30px rgba(33, 150, 243, 0.4);
    }
</style>

</head>

<body>
<div class="container register-container">
    <div class="row justify-content-center w-100">
        <div class="col-lg-5 col-md-7 col-11">
            <div class="register-card mx-auto">

                <div class="text-center mb-5">
                    <img src="{{ asset('assets/img/logoo.png') }}" class="logo mb-4"
                         onerror="this.src='https://via.placeholder.com/100';">
                    <h2>Daftar Akun Baru</h2>
                    <p>Pilih role yang sesuai dengan kamu</p>
                </div>

                <form action="/register" method="POST">
                    @csrf

                    <!-- Role -->
                    <div class="mb-4">
                        <label>Daftar sebagai</label>
                        <select name="role" class="form-select" required>
                            <option value="pencari">Pencari Kos</option>
                            <option value="pemilik">Pemilik Kos</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <!-- Nama -->
                    <div class="mb-4 position-relative">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="name" class="form-control"
                               placeholder="Nama lengkap" required>
                    </div>

                    <!-- Username (BARU) -->
                    <div class="mb-4 position-relative">
                        <span class="input-group-text"><i class="bi bi-at"></i></span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Username" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-4 position-relative">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               placeholder="Email aktif" required>
                    </div>

                    <!-- Password -->
                    <div class="mb-4 position-relative">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control"
                               placeholder="Password (min 6 karakter)" required>
                    </div>

                    <!-- Konfirmasi -->
                    <div class="mb-5 position-relative">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="Konfirmasi password" required>
                    </div>

                    <button class="btn btn-register w-100">Daftar Sekarang</button>
                </form>

            </div>
        </div>
    </div>
</div>
</body>
</html>
