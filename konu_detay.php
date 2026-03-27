<?php
require_once 'config.php';
kullaniciKontrol();



$konu_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($konu_id == 0) {
    header("Location: anasayfa.php");
    exit;
}

$baglanti->query("UPDATE topics SET views = views + 1 WHERE id = $konu_id");

$konu_sql = "SELECT t.*, u.username, u.profile_picture, u.post_count, u.reply_count, c.name as kategori_adi, c.icon as kategori_icon
             FROM topics t
             JOIN users u ON t.user_id = u.id
             JOIN categories c ON t.category_id = c.id
             WHERE t.id = $konu_id";
$konu_result = $baglanti->query($konu_sql);

if ($konu_result->num_rows == 0) {
    header("Location: anasayfa.php");
    exit;
}

$konu = $konu_result->fetch_assoc();

$yanitlar_sql = "SELECT r.*, u.username, u.profile_picture, u.post_count, u.reply_count
                 FROM replies r
                 JOIN users u ON r.user_id = u.id
                 WHERE r.topic_id = $konu_id
                 ORDER BY r.created_at ASC";
$yanitlar = $baglanti->query($yanitlar_sql);

$hata = "";
$basari = "";

if (isset($_POST['yanit_gonder'])) {
    $yanit_icerik = trim($_POST['yanit_icerik']);
    
    if (empty($yanit_icerik)) {
        $hata = "Yanıt içeriği boş olamaz!";
    } elseif ($konu['is_locked'] == 1) {
        $hata = "Bu konu kilitli, yanıt yazılamaz!";
    } else {
        $yanit_icerik_temiz = $baglanti->real_escape_string($yanit_icerik);
        $user_id = $_SESSION['user_id'];
        
        $insert_sql = "INSERT INTO replies (topic_id, user_id, content) VALUES ($konu_id, $user_id, '$yanit_icerik_temiz')";
        
        if ($baglanti->query($insert_sql)) {
            $basari = "Yanıtınız başarıyla gönderildi!";
            header("Refresh:1");
        } else {
            $hata = "Yanıt gönderilirken bir hata oluştu!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo temizle($konu['title']); ?> | HocaUçmaz</title>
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
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        .navbar-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .navbar-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .navbar-links a:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .breadcrumb {
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .topic-header {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .topic-title {
            font-size: 2rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .topic-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: #666;
            font-size: 0.95rem;
            flex-wrap: wrap;
        }

        .category-badge {
            background: #e9ecef;
            color: #495057;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .post-container {
            background: white;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            overflow: hidden;
        }

        .post-author {
            background: #f8f9fa;
            padding: 1.5rem;
            width: 200px;
            text-align: center;
            border-right: 1px solid #e9ecef;
        }

        .post-author img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 0.5rem;
        }

        .post-author .username {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .post-author .user-stats {
            font-size: 0.85rem;
            color: #666;
        }

        .post-content {
            flex: 1;
            padding: 1.5rem;
        }

        .post-text {
            color: #333;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .post-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #e9ecef;
            font-size: 0.9rem;
            color: #666;
        }

        .reply-form {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .reply-form h3 {
            margin-bottom: 1rem;
            color: #333;
        }

        .reply-form textarea {
            width: 100%;
            min-height: 150px;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            resize: vertical;
        }

        .reply-form button {
            margin-top: 1rem;
            padding: 0.8rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .reply-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .locked-message {
            background: #fff3cd;
            color: #856404;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .post-container {
                flex-direction: column;
            }
            .post-author {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e9ecef;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="anasayfa.php" class="navbar-brand">🧙‍♂️ HocaUçmaz</a>
        <div class="navbar-links">
            <a href="anasayfa.php">🏠 Ana Sayfa</a>
            <a href="profilim.php">👤 <?php echo temizle($_SESSION['username']); ?></a>
            <a href="logout.php">🚪 Çıkış</a>
        </div>
    </nav>

    <div class="container">
        <div class="breadcrumb">
            <a href="anasayfa.php">Ana Sayfa</a> → 
            <a href="anasayfa.php?kategori=<?php echo $konu['category_id']; ?>">
                <?php echo $konu['kategori_icon']; ?> <?php echo temizle($konu['kategori_adi']); ?>
            </a> → 
            <span><?php echo temizle($konu['title']); ?></span>
        </div>

        <div class="topic-header">
            <h1 class="topic-title"><?php echo temizle($konu['title']); ?></h1>
            <div class="topic-meta">
                <span class="category-badge"><?php echo $konu['kategori_icon']; ?> <?php echo temizle($konu['kategori_adi']); ?></span>
                <span>👁️ <?php echo $konu['views']; ?> görüntülenme</span>
                <span>💬 <?php echo $konu['reply_count']; ?> yanıt</span>
                <span>🕐 <?php echo tarihFormat($konu['created_at']); ?></span>
            </div>
        </div>

        <div class="post-container">
            <div class="post-author">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($konu['username']); ?>&background=667eea&color=fff&size=80" alt="Avatar">
                <div class="username"><?php echo temizle($konu['username']); ?></div>
                <div class="user-stats">
                    📝 <?php echo $konu['post_count']; ?> konu<br>
                    💬 <?php echo $konu['reply_count']; ?> yanıt
                </div>
            </div>
            <div class="post-content">
                <div class="post-text">
                    <?php echo nl2br(temizle($konu['content'])); ?>
                </div>
                <div class="post-footer">
                    <span>🕐 <?php echo tarihFormat($konu['created_at']); ?></span>
                </div>
            </div>
        </div>

        <?php if ($yanitlar->num_rows > 0): ?>
            <?php while ($yanit = $yanitlar->fetch_assoc()): ?>
                <div class="post-container">
                    <div class="post-author">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($yanit['username']); ?>&background=764ba2&color=fff&size=80" alt="Avatar">
                        <div class="username"><?php echo temizle($yanit['username']); ?></div>
                        <div class="user-stats">
                            📝 <?php echo $yanit['post_count']; ?> konu<br>
                            💬 <?php echo $yanit['reply_count']; ?> yanıt
                        </div>
                    </div>
                    <div class="post-content">
                        <div class="post-text">
                            <?php echo nl2br(temizle($yanit['content'])); ?>
                        </div>
                        <div class="post-footer">
                            <span>🕐 <?php echo tarihFormat($yanit['created_at']); ?></span>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>

        <?php if ($konu['is_locked'] == 1): ?>
            <div class="locked-message">
                🔒 Bu konu kilitlenmiştir. Yeni yanıt yazılamaz.
            </div>
        <?php else: ?>
            <div class="reply-form">
                <h3>💬 Yanıt Yaz</h3>
                
                <?php if ($hata): ?>
                    <div class="alert alert-error"><?php echo $hata; ?></div>
                <?php endif; ?>
                
                <?php if ($basari): ?>
                    <div class="alert alert-success"><?php echo $basari; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <textarea name="yanit_icerik" placeholder="Yanıtınızı buraya yazın..." required></textarea>
                    <button type="submit" name="yanit_gonder">📤 Yanıtı Gönder</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>