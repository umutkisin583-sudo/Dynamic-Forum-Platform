<?php
require_once 'config.php';

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: anasayfa.php");
    exit;
}

$hata = "";
$basari = "";

if (isset($_POST['kayit_ol'])) {
    $kadi = $baglanti->real_escape_string($_POST['username']);
    $email = $baglanti->real_escape_string($_POST['email']);
    $sifre = $_POST['password'];
    $sifre_tekrar = $_POST['password_confirm'];
    $sozlesme_kabul = isset($_POST['terms_accept']);

    
    if (!$sozlesme_kabul) {
        $hata = "⌚ Kullanım şartlarını kabul etmelisiniz!";
    }
    elseif ($sifre !== $sifre_tekrar) {
        $hata = "⌚ Şifreler birbiriyle uyuşmuyor!";
    } 
    elseif (strlen($kadi) < 3) {
        $hata = "⌚ Kullanıcı adı en az 3 karakter olmalıdır!";
    }
    elseif (strlen($sifre) < 6) {
        $hata = "⌚ Şifre en az 6 karakter olmalıdır!";
    }
    else {
        $kontrol_sql = "SELECT id FROM users WHERE username = '$kadi' OR email = '$email'";
        $kontrol = $baglanti->query($kontrol_sql);

        if ($kontrol->num_rows > 0) {
            $hata = "⌚ Bu Kullanıcı Adı veya E-posta zaten kayıtlı!";
        } else {
            $sifreli_sifre = password_hash($sifre, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (username, password, email, user_role, is_active) 
                    VALUES ('$kadi', '$sifreli_sifre', '$email', 'user', 1)";

            if ($baglanti->query($sql) === TRUE) {
                $basari = "✅ Kayıt Başarılı! Şimdi giriş yapabilirsiniz.";
            } else {
                $hata = "Veritabanı hatası: " . $baglanti->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol | HocaUçmaz</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px 0;
        }
        .register-container {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
        }
        .logo {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        h2 { 
            text-align: center; 
            color: #333; 
            margin-bottom: 10px; 
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }
        
        label { 
            display: block; 
            margin-bottom: 8px; 
            color: #555; 
            font-size: 14px; 
            font-weight: 600;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .terms-container {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            max-height: 200px;
            overflow-y: auto;
        }
        
        .terms-container h4 {
            color: #333;
            margin-bottom: 10px;
            font-size: 1rem;
        }
        
        .terms-container p {
            color: #666;
            font-size: 0.85rem;
            line-height: 1.6;
            margin-bottom: 8px;
        }
        
        .terms-container ul {
            margin-left: 20px;
            color: #666;
            font-size: 0.85rem;
        }
        
        .terms-container ul li {
            margin-bottom: 5px;
        }
        
        .checkbox-container {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            gap: 10px;
        }
        
        .checkbox-container input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin: 0;
            cursor: pointer;
            flex-shrink: 0;
        }
        
        .checkbox-container label {
            margin: 0;
            font-size: 14px;
            color: #555;
            cursor: pointer;
            line-height: 1.4;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        button:hover { 
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(39, 174, 96, 0.4);
        }
        
        button:disabled {
            background: #95a5a6;
            cursor: not-allowed;
            transform: none;
        }

        .msg { 
            padding: 12px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            text-align: center; 
            font-size: 14px; 
        }
        .error { 
            background-color: #ffe6e6; 
            color: #d8000c; 
            border: 1px solid #d8000c; 
        }
        .success { 
            background-color: #e6ffe6; 
            color: #155724; 
            border: 1px solid #c3e6cb; 
        }

        .login-link { 
            text-align: center; 
            margin-top: 25px; 
            font-size: 14px; 
        }
        .login-link a { 
            color: #667eea; 
            text-decoration: none; 
            font-weight: bold; 
        }
        .login-link a:hover {
            text-decoration: underline;
        }

        .password-requirements {
            font-size: 12px;
            color: #666;
            margin-top: -15px;
            margin-bottom: 20px;
        }
        
        .required {
            color: #dc3545;
        }
    </style>
    <script>
        function checkTerms() {
            const checkbox = document.getElementById('terms_accept');
            const button = document.getElementById('register_button');
            button.disabled = !checkbox.checked;
        }
    </script>
</head>
<body>
    <div class="register-container">
        <div class="logo">🧙‍♂️</div>
        <h2>HocaUçmaz'a Katılın</h2>
        <p class="subtitle">Ücretsiz hesap oluşturun ve forumumuza katılın</p>

        <?php if($hata): ?>
            <div class="msg error"><?php echo $hata; ?></div>
        <?php endif; ?>

        <?php if($basari): ?>
            <div class="msg success">
                <?php echo $basari; ?><br>
                <a href='login.php' style='color: #155724; font-weight: bold;'>Giriş yapmak için tıklayın →</a>
            </div>
        <?php else: ?>
            <form action="" method="POST">
                <label>👤 Kullanıcı Adı <span class="required">*</span></label>
                <input type="text" name="username" placeholder="Kullanıcı adınızı girin" required minlength="3">
                <div class="password-requirements">En az 3 karakter olmalıdır</div>

                <label>📧 E-Posta Adresi <span class="required">*</span></label>
                <input type="email" name="email" placeholder="ornek@email.com" required>

                <label>🔒 Şifre <span class="required">*</span></label>
                <input type="password" name="password" placeholder="Güvenli bir şifre seçin" required minlength="6">
                <div class="password-requirements">En az 6 karakter olmalıdır</div>

                <label>🔒 Şifre Tekrar <span class="required">*</span></label>
                <input type="password" name="password_confirm" placeholder="Şifrenizi tekrar girin" required>

                <div class="terms-container">
                    <h4>📜 Kullanım Şartları ve Sorumluluk Reddi</h4>
                    <p><strong>HocaUçmaz Forumu'na hoş geldiniz!</strong></p>
                    <p>Kayıt olarak aşağıdaki şartları kabul etmiş olursunuz:</p>
                    <ul>
                        <li><strong>İçerik Sorumluluğu:</strong> Kullanıcılar tarafından paylaşılan tüm içeriklerden (konular, yorumlar, bağlantılar) kullanıcıların kendisi sorumludur. Site yönetimi bu içeriklerden sorumlu tutulamaz.</li>
                        <li><strong>Dolandırıcılık ve Zararlı İçerik:</strong> Platformumuzda gerçekleşebilecek herhangi bir dolandırıcılık, aldatma, yanıltıcı bilgi paylaşımı veya zararlı faaliyetlerden site yönetimi sorumlu değildir.</li>
                        <li><strong>Üçüncü Taraf Bağlantıları:</strong> Kullanıcılar tarafından paylaşılan dış bağlantılar ve linklerden kaynaklanan sorunlardan site yönetimi sorumlu tutulamaz.</li>
                        <li><strong>Kişisel Veriler:</strong> Kendi kişisel bilgilerinizi korumak sizin sorumluluğunuzdadır. Şüpheli içeriklerle karşılaşırsanız yöneticilere bildirin.</li>
                        <li><strong>Kurallara Uyum:</strong> Forum kurallarına uymayan kullanıcılar uyarı almadan hesap askıya alınabilir veya silinebilir.</li>
                        <li><strong>Hizmet Değişiklikleri:</strong> Site yönetimi, önceden haber vermeksizin hizmeti değiştirme, askıya alma veya sonlandırma hakkını saklı tutar.</li>
                    </ul>
                    <p style="margin-top: 10px;"><strong>⚠️ ÖNEMLİ:</strong> Bu platformu kullanırken dikkatli olun, bilinmeyen kişilerle kişisel bilgi paylaşmayın ve şüpheli durumları bildirin.</p>
                </div>

                <div class="checkbox-container">
                    <input type="checkbox" id="terms_accept" name="terms_accept" onchange="checkTerms()" required>
                    <label for="terms_accept">
                        Kullanım şartlarını ve sorumluluk reddini okudum, anladım ve kabul ediyorum. <span class="required">*</span>
                    </label>
                </div>

                <button type="submit" name="kayit_ol" id="register_button" disabled>🚀 Kayıt Ol</button>
            </form>
        <?php endif; ?>

        <div class="login-link">
            Zaten hesabınız var mı? <a href="login.php">Giriş Yapın</a>
        </div>
    </div>
</body>
</html>