<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Web Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2><i class="fas fa-shield-alt me-2"></i>Login</h2>
                <p>Masuk ke dashboard administrator</p>
            </div>
            
            <div class="login-form">
                <div class="form-floating">
                    <input type="email" class="form-control" 
                           id="email" name="email" placeholder="Email" 
                           value="admin@example.com" readonly>
                    <label for="email"><i class="fas fa-envelope me-2"></i>Email</label>
                </div>
                
                <div class="form-floating">
                    <input type="password" class="form-control" 
                           id="password" name="password" placeholder="Password" 
                           value="password123" readonly>
                    <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                </div>
                
                <div class="remember-forgot">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                        <label class="form-check-label" for="remember">
                            Ingat saya
                        </label>
                    </div>
                    <a href="#" class="forgot-password">Lupa password?</a>
                </div>
                
                <button type="button" class="btn btn-login" onclick="handleLogin()">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                </button>
            </div>
            
            <div class="divider">
                <span>atau</span>
            </div>
            
            <div class="social-login">
                <button type="button" class="btn btn-social">
                    <i class="fab fa-google"></i>
                </button>
                <button type="button" class="btn btn-social">
                    <i class="fab fa-microsoft"></i>
                </button>
            </div>
            
            <div class="login-footer">
                <p>Belum punya akun? <a href="#">Daftar di sini</a></p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function handleLogin() {
            // Simulasi loading
            const button = document.querySelector('.btn-login');
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            button.disabled = true;
            
            // Simulasi delay 1.5 detik
            setTimeout(() => {
                // Redirect ke dashboard
                window.location.href = '{{ route("dashboard") }}';
            }, 1500);
        }
    </script>
</body>
</html>
