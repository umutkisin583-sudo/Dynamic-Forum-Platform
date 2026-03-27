<?php
require_once 'config.php';
kullaniciKontrol();

$hata = "";
$basari = "";

$kategoriler = $baglanti->query("SELECT * FROM categories ORDER BY name");

if (isset($_POST['konu_ac'])) {
    $baslik = trim($_POST['baslik']);
    $icerik = trim($_POST['icerik']);
    $kategori_id = intval($_POST['kategori_id']);
    
    if (empty($baslik)) {
        $hata = "Konu başlığı boş olamaz!";
    } elseif (empty($icerik)) {
        $hata = "Konu içeriği boş olamaz!";
    } elseif ($kategori_id == 0) {
        $hata = "Lütfen bir kategori seçin!";
    } else {
        $baslik_temiz = $baglanti->real_escape_string($baslik);
        $icerik_temiz = $baglanti->real_escape_string($icerik);
        $user_id = $_SESSION['user_id'];
        
        $sql = "INSERT INTO topics (title, content, category_id, user_id) 
                VALUES ('$baslik_temiz', '$icerik_temiz', $kategori_id, $user_id)";
        
        if ($baglanti->query($sql)) {
            $yeni_konu_id = $baglanti->insert_id;
            header("Location: konu_detay.php?id=$yeni_konu_id");
            exit;
        } else {
            $hata = "Konu açılırken bir hata oluştu: " . $baglanti->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Konu Aç | HocaUçmaz</title>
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
            transition: color 0.3s;
        }

        .navbar-links a:hover {
            color: #667eea;
        }

        .container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .form-card {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .form-card h1 {
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }

        .form-card p {
            color: #666;
            margin-bottom: 2rem;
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
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
        }

        .form-group textarea {
            min-height: 200px;
            resize: vertical;
        }

        .form-group select {
            cursor: pointer;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        @media (max-width: 768px) {
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="anasayfa.php" class="navbar-brand">🧙‍♂️ HocaUçmaz</a>
        <div class="navbar-links">
            <a href="anasayfa.php">🏠 Ana Sayfa</a>
            <a href="profilim.php">👤 Profilim</a>
            <a href="logout.php">🚪 Çıkış</a>
        </div>
    </nav>

    <div class="container">
        <div class="form-card">
            <h1>✨ Yeni Konu Aç</h1>
            <p>Forumumuzda yeni bir konu açarak topluluğa katılın!</p>

            <?php if ($hata): ?>
                <div class="alert alert-error"><?php echo $hata; ?></div>
            <?php endif; ?>

            <?php if ($basari): ?>
                <div class="alert alert-success"><?php echo $basari; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="baslik">📝 Konu Başlığı</label>
                    <input type="text" id="baslik" name="baslik" placeholder="Konunuzun başlığını girin..." required>
                </div>

                <div class="form-group">
                    <label for="kategori_id">📂 Kategori</label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="0">Kategori Seçin</option>
                        <?php while ($kat = $kategoriler->fetch_assoc()): ?>
                            <option value="<?php echo $kat['id']; ?>">
                                <?php echo $kat['icon']; ?> <?php echo temizle($kat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="icerik">💬 Konu İçeriği</label>
                    <textarea id="icerik" name="icerik" placeholder="Konunuzu detaylı bir şekilde anlatın..." required></textarea>
                </div>

                <div class="button-group">
                    <button type="submit" name="konu_ac" class="btn btn-primary">🚀 Konuyu Yayınla</button>
                    <a href="anasayfa.php" class="btn btn-secondary">❌ İptal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>