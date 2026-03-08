<?php 
require_once 'includes/header.php'; 

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // Cek apakah email sudah terdaftar
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        $error = "Email sudah terdaftar! Gunakan email lain.";
    } else {
        // Hash Password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert User Baru
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        if ($stmt->execute([$name, $email, $hashed_password])) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Terjadi kesalahan sistem.";
        }
    }
}
?>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    .bg-pattern {
        background-image: radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.15) 1px, transparent 0);
        background-size: 20px 20px;
    }
</style>

<div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row w-full max-w-4xl transform transition-all hover:scale-[1.005] duration-300 border border-gray-100">
        
        <div class="w-full md:w-1/2 bg-gradient-to-br from-blue-600 to-indigo-700 p-8 flex flex-col justify-center items-center text-white relative overflow-hidden">
            
            <div class="absolute inset-0 bg-pattern"></div>
            
            <div class="absolute top-10 left-10 w-20 h-20 bg-white opacity-10 rounded-full blur-xl animate-pulse"></div>
            <div class="absolute bottom-10 right-10 w-32 h-32 bg-blue-400 opacity-20 rounded-full blur-2xl"></div>

            <div class="relative z-10 text-center">
                <h2 class="text-3xl font-bold mb-3 tracking-wide">Selamat Datang!</h2>
                <p class="text-blue-100 mb-8 text-sm opacity-90">Bergabunglah sekarang untuk pengalaman belanja elektronik terbaik.</p>
                
                <div class="animate-float">
                    <i class="fas fa-rocket text-9xl text-white opacity-90 drop-shadow-2xl"></i>
                </div>
                
                <div class="mt-8 flex gap-2 justify-center opacity-70">
                    <i class="fas fa-circle text-[8px]"></i>
                    <i class="fas fa-circle text-[8px] animate-bounce"></i>
                    <i class="fas fa-circle text-[8px]"></i>
                </div>
            </div>

            <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
                <svg class="relative block w-[calc(100%+1.3px)] h-[60px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="fill-white opacity-20"></path>
                </svg>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12 bg-white relative">
            <div class="text-center md:text-left mb-8">
                <h3 class="text-2xl font-extrabold text-gray-800">Buat Akun Baru</h3>
                <p class="text-sm text-gray-500 mt-1">Lengkapi data diri Anda di bawah ini.</p>
            </div>

            <form method="POST" class="space-y-6">
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                    </div>
                    <input type="text" name="name" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white" placeholder="Nama Lengkap">
                </div>

                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                    </div>
                    <input type="email" name="email" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white" placeholder="Alamat Email">
                </div>

                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                    </div>
                    <input type="password" name="password" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all bg-gray-50 focus:bg-white" placeholder="Password">
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3.5 rounded-lg shadow-lg hover:bg-blue-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                    <span>Daftar Sekarang</span>
                    <i class="fas fa-arrow-right text-sm"></i>
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-gray-600">
                    Sudah punya akun? 
                    <a href="login.php" class="text-blue-600 font-bold hover:underline">Masuk disini</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php if($error): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '<?= $error ?>',
        confirmButtonColor: '#2563EB'
    });
</script>
<?php endif; ?>

<?php if($success): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $success ?>',
        confirmButtonText: 'Lanjut Login',
        confirmButtonColor: '#2563EB'
    }).then(() => {
        window.location.href = 'login.php';
    });
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>