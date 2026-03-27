<?php
require_once 'config.php';
kullaniciKontrol();

$user_id = $_SESSION['user_id'];

$kullanici_sql = "SELECT * FROM users WHERE id = $user_id";
$kullanici = $baglanti->query($kullanici_sql)->fetch_assoc();

$konular_sql = "SELECT t.*, c.name as kategori_adi, c.icon as kategori_icon 
                FROM topics t 
                JOIN categories c ON t.category_id = c.id 
                WHERE t.user_id = $user_id 
                ORDER BY t.created_at DESC 
                LIMIT 10";
$konular = $baglanti->query($konular_sql);

$yanitlar_sql = "SELECT r.*, t.title as konu_basligi, t.id as konu_id 
                 FROM replies r 
                 JOIN topics t ON r.topic_id = t.id 
                 WHERE r.user_id = $user_id 
                 ORDER BY r.created_at DESC 
                 LIMIT 10";
$yanitlar = $baglanti->query($yanitlar_sql);

$hata = "";
$basari = "";

if (isset($_POST['profil_guncelle'])) {
    $bio = trim($_POST['bio']);
    $bio_temiz = $baglanti->real_escape_string($bio);
    
    $update_sql = "UPDATE users SET bio = '$bio_temiz' WHERE id = $user_id";
    
    if ($baglanti->query($update_sql)) {
        $basari = "Profil başarıyla güncellendi!";
        $kullanici['bio'] = $bio;
    } else {
        $hata = "Profil güncellenirken bir hata oluştu!";
    }
}


if (isset($_POST['sifre_degistir'])) {
    $eski_sifre = $_POST['eski_sifre'];
    $yeni_sifre = $_POST['yeni_sifre'];
    $yeni_sifre_tekrar = $_POST['yeni_sifre_tekrar'];
    
    if (!password_verify($eski_sifre, $kullanici['password'])) {
        $hata = "Eski şifreniz yanlış!";
    } elseif ($yeni_sifre !== $yeni_sifre_tekrar) {
        $hata = "Yeni şifreler eşleşmiyor!";
    } elseif (strlen($yeni_sifre) < 6) {
        $hata = "Yeni şifre en az 6 karakter olmalıdır!";
    } else {
        $yeni_sifre_hash = password_hash($yeni_sifre, PASSWORD_DEFAULT);
        $update_sql = "UPDATE users SET password = '$yeni_sifre_hash' WHERE id = $user_id";
        
        if ($baglanti->query($update_sql)) {
            $basari = "Şifreniz başarıyla değiştirildi!";
        } else {
            $hata = "Şifre değiştirilirken bir hata oluştu!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profilim | HocaUçmaz</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.98);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        .navbar-links a {
            text-decoration: none;
            color: #333;
            margin-left: 1.5rem;
            font-weight: 500;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .profile-header {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
        }

        .profile-info h1 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .profile-stats {
            display: flex;
            gap: 2rem;
            margin-top: 1rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }

        .tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .tab {
            padding: 1rem 2rem;
            background: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }

        .tab:hover, .tab.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .card h2 {
            color: #333;
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid #667eea;
        }

        .topic-item {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .topic-item:last-child {
            border-bottom: none;
        }

        .topic-item a {
            color: #333;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .topic-item a:hover {
            color: #667eea;
        }

        .topic-meta {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
    </style>
    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</head>
<body>
    <nav class="navbar">
        <a href="anasayfa.php" class="navbar-brand">🧙‍♂️ HocaUçmaz</a>
        <div class="navbar-links">
            <a href="anasayfa.php">🏠 Ana Sayfa</a>
            <a href="logout.php">🚪 Çıkış</a>
        </div>
    </nav>

    <div class="container">
        <?php if ($hata): ?>
            <div class="alert alert-error"><?php echo $hata; ?></div>
        <?php endif; ?>
        
        <?php if ($basari): ?>
            <div class="alert alert-success"><?php echo $basari; ?></div>
        <?php endif; ?>

        <div class="profile-header">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($kullanici['username']); ?>&background=667eea&color=fff&size=120" alt="Avatar" class="profile-avatar">
            <div class="profile-info">
                <h1>👤 <?php echo temizle($kullanici['username']); ?></h1>
                <p style="color: #666; margin-top: 0.5rem;">
                    <?php echo $kullanici['bio'] ? temizle($kullanici['bio']) : 'Henüz biyografi eklenmemiş.'; ?>
                </p>
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $kullanici['post_count']; ?></div>
                        <div class="stat-label">Konu</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $kullanici['reply_count']; ?></div>
                        <div class="stat-label">Yanıt</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $kullanici['post_count'] + $kullanici['reply_count']; ?></div>
                        <div class="stat-label">Toplam Puan</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tabs">
            <button class="tab active" onclick="showTab('konularim')">📝 Konularım</button>
            <button class="tab" onclick="showTab('yanitlarim')">💬 Yanıtlarım</button>
            <button class="tab" onclick="showTab('ayarlar')">⚙️ Ayarlar</button>
        </div>

        <div id="konularim" class="tab-content active">
            <div class="card">
                <h2>📝 Açtığım Konular</h2>
                <?php if ($konular->num_rows > 0): ?>
                    <?php while ($konu = $konular->fetch_assoc()): ?>
                        <div class="topic-item">
                            <a href="konu_detay.php?id=<?php echo $konu['id']; ?>">
                                <?php echo temizle($konu['title']); ?>
                            </a>
                            <div class="topic-meta">
                                <?php echo $konu['kategori_icon']; ?> <?php echo temizle($konu['kategori_adi']); ?> • 
                                👁️ <?php echo $konu['views']; ?> görüntülenme • 
                                💬 <?php echo $konu['reply_count']; ?> yanıt • 
                                🕐 <?php echo tarihFormat($konu['created_at']); ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Henüz konu açmadınız.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div id="yanitlarim" class="tab-content">
            <div class="card">
                <h2>💬 Yanıtlarım</h2>
                <?php if ($yanitlar->num_rows > 0): ?>
                    <?php while ($yanit = $yanitlar->fetch_assoc()): ?>
                        <div class="topic-item">
                            <a href="konu_detay.php?id=<?php echo $yanit['konu_id']; ?>">
                                Re: <?php echo temizle($yanit['konu_basligi']); ?>
                            </a>
                            <div class="topic-meta">
                                <?php echo mb_substr(strip_tags($yanit['content']), 0, 100); ?>... • 
                                🕐 <?php echo tarihFormat($yanit['created_at']); ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Henüz yanıt yazmadınız.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div id="ayarlar" class="tab-content">
            <div class="card">
                <h2>📝 Biyografi Güncelle</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Hakkımda</label>
                        <textarea name="bio" placeholder="Kendinizden bahsedin..."><?php echo temizle($kullanici['bio']); ?></textarea>
                    </div>
                    <button type="submit" name="profil_guncelle" class="btn btn-primary">💾 Kaydet</button>
                </form>
            </div>

            <div class="card">
                <h2>🔒 Şifre Değiştir</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Eski Şifre</label>
                        <input type="password" name="eski_sifre" required>
                    </div>
                    <div class="form-group">
                        <label>Yeni Şifre</label>
                        <input type="password" name="yeni_sifre" required>
                    </div>
                    <div class="form-group">
                        <label>Yeni Şifre (Tekrar)</label>
                        <input type="password" name="yeni_sifre_tekrar" required>
                    </div>
                    <button type="submit" name="sifre_degistir" class="btn btn-primary">🔐 Şifreyi Değiştir</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>