<?php
require_once 'config.php';

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: anasayfa.php");
    exit;
}

$hata = "";
$hatirlanan_kadi = "";

if (isset($_COOKIE['kullanici_adi_hatirla'])) {
    $hatirlanan_kadi = $_COOKIE['kullanici_adi_hatirla'];
}

if (isset($_POST['giris_yap'])) {
    $kadi = $baglanti->real_escape_string($_POST['username']);
    $sifre = $_POST['password'];
    $beni_hatirla = isset($_POST['remember_me']);
    
    $sql = "SELECT * FROM users WHERE username = '$kadi'";
    $sonuc = $baglanti->query($sql);

    if ($sonuc->num_rows > 0) {
        $uye = $sonuc->fetch_assoc();
        
        if ($uye['is_active'] == 0) {
            $hata = "⛔ Hesabınız YASAKLANMIŞTIR! Yönetici ile görüşün.";
        }
        elseif (password_verify($sifre, $uye['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $uye['id'];
            $_SESSION['username'] = $uye['username'];
            $_SESSION['role'] = $uye['user_role'];
            
            if ($beni_hatirla) {
                setcookie('kullanici_adi_hatirla', $kadi, time() + (86400 * 30), "/");
            } else {
                if (isset($_COOKIE['kullanici_adi_hatirla'])) {
                    setcookie('kullanici_adi_hatirla', '', time() - 3600, "/");
                }
            }

            
            header("Location: anasayfa.php");
            exit;
            
        } else {
            $hata = "❌ Şifre yanlış!";
        }
    } else {
        $hata = "❌ Böyle bir kullanıcı bulunamadı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap | HocaUçmaz</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        .logo {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .login-container h2 {
            margin-bottom: 10px;
            color: #333;
            text-align: center;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
            font-weight: 600;
        }
        .input-group input[type="text"], 
        .input-group input[type="password"] {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        .input-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            font-size: 14px;
            color: #555;
        }
        .remember-me input {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .error-msg {
            background-color: #ffe6e6;
            color: #d8000c;
            border: 1px solid #d8000c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
        .register-link {
            margin-top: 25px;
            font-size: 14px;
            color: #666;
            text-align: center;
        }
        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        
        .test-accounts {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 13px;
        }
        .test-accounts h4 {
            color: #333;
            margin-bottom: 10px;
        }
        .test-accounts p {
            margin: 5px 0;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">🧙‍♂️</div>
        <h2>HocaUçmaz'a Hoş Geldiniz</h2>
        <p class="subtitle">Forum hesabınıza giriş yapın</p>

        <?php if($hata): ?>
            <div class="error-msg"><?php echo $hata; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="input-group">
                <label for="username">Kullanıcı Adı</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($hatirlanan_kadi); ?>" required autofocus>
            </div>

            <div class="input-group">
                <label for="password">Şifre</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="remember-me">
                <input type="checkbox" id="remember_me" name="remember_me" <?php if($hatirlanan_kadi) echo "checked"; ?>>
                <label for="remember_me">Beni Hatırla</label>
            </div>

            <button type="submit" name="giris_yap">🚀 Giriş Yap</button>
        </form>

        <div class="register-link">
            Hesabınız yok mu? <a href="register.php">Hemen Kayıt Olun</a>
        </div>
        
        <div class="test-accounts">
            <h4>🧪 Test Hesapları:</h4>
            <p><strong>Admin:</strong> admin / admin123</p>
            <p><strong>Kullanıcı:</strong> kadir123q / 123456</p>
        </div>
    </div>
</body>
</html>