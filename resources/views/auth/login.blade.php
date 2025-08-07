<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Login - Aplikasi Listrik</title>

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- === Custom Styling === -->
  <style>
    body {
        background-color: rgb(4, 8, 28) !important;
        background-image: 
            radial-gradient(circle at 15% 50%, rgba(65, 84, 241, 0.2), transparent 40%),
            radial-gradient(circle at 85% 30%, rgba(13, 110, 253, 0.15), transparent 40%);
        font-family: "Open Sans", sans-serif;
    }
    .card {
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        background-color: rgba(255, 255, 255, 0.1); 
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 
            0 8px 32px 0 rgba(0, 0, 0, 0.37), 
            0 0 20px rgba(65, 84, 241, 0.2); 
    }
    .card-body { color: #fff; }
    .card-title { font-family: "Poppins", sans-serif; color: #fff; }
    .form-label, .form-check-label { color: #f0f0f0; }
    .text-center.small { color: #adb5bd; }
    .form-control { 
        background-color: rgba(255, 255, 255, 0.15); 
        border: 1px solid rgba(255, 255, 255, 0.2); 
        color: #fff;
    }
    
    /* Style untuk placeholder */
    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.5); /* Warna putih semi-transparan */
        opacity: 1; /* Diperlukan untuk beberapa browser */
    }
    
    .btn-primary {
        background: linear-gradient(45deg, #0d6efd, #4154f1);
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(65, 84, 241, 0.4);
        font-weight: 600;
    }
    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(65, 84, 241, 0.6);
    }
    .credits { padding-top: 20px; font-size: 13px; color: rgba(255, 255, 255, 0.7); }
    .credits a { color: #fff; transition: 0.3s; }
    .credits a:hover { color: #a3b1ff; }
  </style>
</head>

<body>
  <main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="card w-100 mb-3">
                <div class="card-body p-4 p-md-5">

                  <div class="text-center mb-4">
                    <img src="{{ asset('assets/img/r.png') }}" alt="Logo" style="width: 80px; height: auto;">
                  </div>

                  <div class="text-center mb-4">
                    <h5 class="card-title pb-0 fs-4">Selamat Datang</h5>
                    <p class="small">Silakan masuk untuk melanjutkan</p>
                  </div>

                  <form class="row g-3" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="col-12">
                      <label for="yourEmail" class="form-label">Email</label>
                      {{-- Placeholder ditambahkan di sini --}}
                      <input type="email" name="email" class="form-control" id="yourEmail" required value="{{ old('email') }}" placeholder="Masukkan Email Anda">
                      @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      {{-- Placeholder ditambahkan di sini --}}
                      <input type="password" name="password" class="form-control" id="yourPassword" required placeholder="Masukkan Password Anda">
                      @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Ingat saya</label>
                      </div>
                    </div>
                    <div class="col-12 mt-4">
                      <button class="btn btn-primary w-100 py-2" type="submit">Login</button>
                    </div>
                  </form>
                </div>
              </div>

              <div class="credits">
                Didesain oleh <a href="#">Xyrust</a>
              </div>

            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
</body>
</html>
