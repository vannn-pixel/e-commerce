<?php 
require_once 'includes/header.php'; 

// Cek jika user sudah login, lempar ke index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$redirect_url = '';
$user_name_js = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        
        $user_name_js = $user['name']; 

        if($user['role'] === 'admin'){
            $redirect_url = 'admin/index.php';
        } else {
            $redirect_url = 'index.php';
        }
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script>

<style>
    /* Animasi Melayang untuk Ikon Sidik Jari */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }
    
    /* Animasi Blob Background Halus */
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob { animation: blob 7s infinite; }
    .animation-delay-2000 { animation-delay: 2s; }
    .animation-delay-4000 { animation-delay: 4s; }

    /* Pola Grid Halus */
    .bg-grid-slate {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32' width='32' height='32' fill='none' stroke='rgba(255,255,255,0.05)'%3E%3Cpath d='M0 .5H31.5V32'/%3E%3C/svg%3E");
    }

    .swal2-popup { border-radius: 24px !important; padding: 2rem !important; }
    .swal2-title { font-family: ui-sans-serif, system-ui, sans-serif !important; }
</style>

<div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row w-full max-w-4xl border border-gray-100 relative z-10 h-[600px]">
        
        <div class="w-full md:w-1/2 bg-gradient-to-br from-blue-900 to-indigo-900 relative overflow-hidden flex flex-col justify-center items-center text-white p-10">
            
            <div class="absolute inset-0 bg-grid-slate"></div>
            <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute top-0 -right-4 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>

            <div class="relative z-10 text-center animate-float">
                <div class="mb-6 inline-flex p-6 bg-white/10 backdrop-blur-md rounded-3xl shadow-2xl border border-white/20">
                    <i class="fas fa-fingerprint text-7xl text-blue-200 drop-shadow-lg"></i>
                </div>
                
                <h2 class="text-3xl font-bold mb-3 tracking-tight">Akses Member</h2>
                <p class="text-blue-100 text-sm leading-relaxed max-w-xs mx-auto opacity-80">
                    Masuk dengan aman untuk mengelola pesanan dan profil Anda.
                </p>
                
                <div class="mt-8 flex justify-center gap-4 text-blue-200/60 text-xs uppercase tracking-widest font-bold">
                    <span class="flex items-center gap-1"><i class="fas fa-lock"></i> Secure</span>
                    <span class="flex items-center gap-1"><i class="fas fa-shield-alt"></i> Encrypted</span>
                </div>
            </div>

            <div class="absolute bottom-6 text-[10px] text-white/30 font-mono tracking-widest uppercase">
                ElectroTech Security System
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12 bg-white relative flex flex-col justify-center">
            
            <div class="mb-8">
                <h3 class="text-2xl font-extrabold text-gray-900">Selamat Datang! 👋</h3>
                <p class="text-sm text-gray-500 mt-2">Silakan masuk ke akun Anda.</p>
            </div>

            <form method="POST" class="space-y-5">
                <div class="space-y-1">
                    <label class="text-xs font-bold text-gray-600 uppercase tracking-wide ml-1">Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400 group-focus-within:text-indigo-500 transition-colors"></i>
                        </div>
                        <input type="email" name="email" required 
                               class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm font-medium" 
                               placeholder="nama@email.com">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-gray-600 uppercase tracking-wide ml-1">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400 group-focus-within:text-indigo-500 transition-colors"></i>
                        </div>
                        
                        <input type="password" name="password" id="passwordInput" required 
                               class="w-full pl-11 pr-12 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm font-medium" 
                               placeholder="••••••••">
                        
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-indigo-600 focus:outline-none cursor-pointer transition-colors">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 group mt-6">
                    <span>Masuk Sekarang</span>
                    <i class="fas fa-arrow-right text-sm transform group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-500">
                    Belum punya akun? 
                    <a href="register.php" class="text-indigo-600 font-bold hover:underline ml-1">Daftar Gratis</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('passwordInput');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>

<?php if($error): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal Masuk',
        text: '<?= $error ?>',
        confirmButtonColor: '#4F46E5',
        customClass: { popup: 'rounded-3xl' }
    });
</script>
<?php endif; ?>

<?php if($redirect_url): ?>
<script>
    Swal.fire({
        icon: false, // Matikan icon bawaan
        html: `
            <div class="flex flex-col items-center justify-center pt-2">
                <dotlottie-player 
                    src="https://lottie.host/567990c7-274e-4f36-84e9-2df67464da92/2w7y2h5T9l.json" 
                    background="transparent" 
                    speed="1" 
                    style="width: 150px; height: 150px;" 
                    autoplay>
                </dotlottie-player>
                
                <h2 class="text-2xl font-extrabold text-gray-900 mt-2">Login Berhasil!</h2>
                <p class="text-gray-500 mt-2 text-sm">Selamat datang kembali, <span class="text-indigo-600 font-bold"><?= htmlspecialchars($user_name_js) ?></span></p>
            </div>
        `,
        showConfirmButton: false,
        timer: 2500, // Durasi 2.5 detik
        timerProgressBar: true,
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            const b = Swal.getHtmlContainer().querySelector('.swal2-timer-progress-bar');
            if (b) { b.style.backgroundColor = '#4F46E5'; }
        },
        willClose: () => {
            window.location.href = '<?= $redirect_url ?>';
        }
    });
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>