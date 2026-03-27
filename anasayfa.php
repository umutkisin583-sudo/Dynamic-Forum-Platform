<?php
require_once 'config.php';
kullaniciKontrol();

// Kategoriye göre filtreleme
$kategori_id = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;

// Konuları çek
if ($kategori_id > 0) {
    $konular_sql = "SELECT t.*, u.username, u.id as user_id, c.name as kategori_adi, c.icon as kategori_icon, c.id as category_id 
                    FROM topics t 
                    JOIN users u ON t.user_id = u.id 
                    JOIN categories c ON t.category_id = c.id 
                    WHERE t.category_id = $kategori_id 
                    ORDER BY t.is_pinned DESC, t.updated_at DESC";
} else {
    $konular_sql = "SELECT t.*, u.username, u.id as user_id, c.name as kategori_adi, c.icon as kategori_icon, c.id as category_id 
                    FROM topics t 
                    JOIN users u ON t.user_id = u.id 
                    JOIN categories c ON t.category_id = c.id 
                    ORDER BY t.is_pinned DESC, t.updated_at DESC";
}
$konular = $baglanti->query($konular_sql);

$kategoriler = $baglanti->query("SELECT * FROM categories ORDER BY name");

$populer_sql = "SELECT id, username, (post_count + reply_count) as toplam_puan 
                FROM users 
                WHERE is_active = 1 
                ORDER BY toplam_puan DESC 
                LIMIT 5";
$populer_muritler = $baglanti->query($populer_sql);

$secili_kategori = null;
if ($kategori_id > 0) {
    $kategori_sql = "SELECT * FROM categories WHERE id = $kategori_id";
    $kategori_result = $baglanti->query($kategori_sql);
    if ($kategori_result->num_rows > 0) {
        $secili_kategori = $kategori_result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HocaUçmaz - Forum Ana Sayfa</title>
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
            background-clip: text;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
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

        .navbar-links a.logout {
            color: #dc3545;
        }

        .navbar-links a.logout:hover {
            background: rgba(220, 53, 69, 0.1);
        }

        .navbar-links a.admin {
            background: #28a745;
            color: white;
        }

        .navbar-links a.admin:hover {
            background: #218838;
        }

        .main-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 70% 30%;
            gap: 2rem;
        }

        .page-header {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .page-header h1 {
            color: #333;
            font-size: 1.8rem;
        }

        .page-header p {
            color: #666;
            margin-top: 0.5rem;
        }

        .filter-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.5rem 1rem;
            background: #e9ecef;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .filter-btn:hover, .filter-btn.active {
            background: #667eea;
            color: white;
        }

        .topics-section {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .topic-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .topic-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .topic-card.pinned {
            border-left: 4px solid #ffc107;
        }

        .topic-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.8rem;
            text-decoration: none;
            display: block;
        }

        .topic-title:hover {
            color: #667eea;
        }

        .topic-preview {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 0.8rem;
            line-height: 1.5;
        }

        .topic-meta {
            color: #666;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .topic-meta span {
            display: flex;
            align-items: center;
        }

        .meta-divider {
            color: #ddd;
        }

        .category-badge {
            background: #e9ecef;
            color: #495057;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .category-badge:hover {
            background: #667eea;
            color: white;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .new-topic-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.2rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .new-topic-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .widget {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .widget-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid #667eea;
        }

        .widget-list {
            list-style: none;
        }

        .widget-list li {
            padding: 0.8rem 0;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .widget-list li:last-child {
            border-bottom: none;
        }

        .widget-list li:hover {
            padding-left: 0.5rem;
        }

        .widget-list a {
            text-decoration: none;
            color: #555;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .widget-list a:hover {
            color: #667eea;
        }

        /* Profil linki için özel stil */
        .profile-link {
            text-decoration: none;
            color: #555;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
        }

        .profile-link:hover {
            color: #667eea;
        }

        .user-rank {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .empty-message {
            background: white;
            padding: 3rem;
            border-radius: 12px;
            text-align: center;
            color: #666;
        }

        @media (max-width: 1024px) {
            .main-container {
                grid-template-columns: 100%;
            }
            .sidebar {
                order: -1;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
            .navbar-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            .main-container {
                padding: 0 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="anasayfa.php" class="navbar-brand" style="cursor: pointer;">🧙‍♂️ HocaUçmaz</a>
        <div class="navbar-links">
            <a href="profilim.php">👤 <?php echo temizle($_SESSION['username']); ?></a>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="admin_panel.php" class="admin">⚙️ Yönetim Paneli</a>
            <?php endif; ?>
            <a href="logout.php" class="logout">🚪 Çıkış Yap</a>
        </div>
    </nav>

    <div class="main-container">
        <section class="topics-section">
            <?php if ($secili_kategori): ?>
                <div class="page-header">
                    <h1><?php echo $secili_kategori['icon']; ?> <?php echo temizle($secili_kategori['name']); ?></h1>
                    <p><?php echo temizle($secili_kategori['description']); ?></p>
                    <div class="filter-buttons">
                        <a href="anasayfa.php" class="filter-btn">📋 Tüm Konular</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="page-header">
                    <h1>📋 Tüm Konular</h1>
                    <p>Forum'daki tüm konuları görebilirsiniz</p>
                </div>
            <?php endif; ?>

            <?php if ($konular->num_rows > 0): ?>
                <?php while ($konu = $konular->fetch_assoc()): ?>
                    <div class="topic-card <?php echo $konu['is_pinned'] ? 'pinned' : ''; ?>">
                        <?php if ($konu['is_pinned']): ?>
                            <span style="color: #ffc107; font-weight: bold;">📌 Sabitlenmiş</span>
                        <?php endif; ?>
                        
                        <a href="konu_detay.php?id=<?php echo $konu['id']; ?>" class="topic-title">
                            <?php echo temizle($konu['title']); ?>
                        </a>
                        
                        <div class="topic-preview">
                            <?php echo mb_substr(strip_tags($konu['content']), 0, 150) . '...'; ?>
                        </div>
                        
                        <div class="topic-meta">
                            <a href="kullanici_profil.php?id=<?php echo $konu['user_id']; ?>" style="text-decoration: none; color: #666;">
                                <span>👤 <?php echo temizle($konu['username']); ?></span>
                            </a>
                            <span class="meta-divider">•</span>
                            <span>🕐 <?php echo tarihFormat($konu['created_at']); ?></span>
                            <span class="meta-divider">•</span>
                            <span>👁️ <?php echo $konu['views']; ?> görüntülenme</span>
                            <span class="meta-divider">•</span>
                            <span>💬 <?php echo $konu['reply_count']; ?> yanıt</span>
                            <span class="meta-divider">•</span>
                            <a href="anasayfa.php?kategori=<?php echo $konu['category_id']; ?>" class="category-badge" style="text-decoration: none; cursor: pointer;">
                                <?php echo $konu['kategori_icon']; ?> <?php echo temizle($konu['kategori_adi']); ?>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-message">
                    <h2>📝 Henüz konu yok</h2>
                    <p>Bu kategoride henüz konu açılmamış. İlk konuyu sen aç!</p>
                </div>
            <?php endif; ?>
        </section>

        <aside class="sidebar">
            <a href="yeni_konu.php" class="new-topic-btn">✨ Yeni Konu Aç</a>

            <div class="widget">
                <h3 class="widget-title">🔥 En Çok Konu Açanlar</h3>
                <ul class="widget-list">
                    <?php while ($murit = $populer_muritler->fetch_assoc()): ?>
                        <li>
                            <a href="kullanici_profil.php?id=<?php echo $murit['id']; ?>" class="profile-link">
                                <span>👤 <?php echo temizle($murit['username']); ?></span>
                                <span class="user-rank">⭐ <?php echo $murit['toplam_puan']; ?></span>
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>

            <div class="widget">
                <h3 class="widget-title">📂 Kategoriler</h3>
                <ul class="widget-list">
                    <?php while ($kat = $kategoriler->fetch_assoc()): ?>
                        <li>
                            <a href="anasayfa.php?kategori=<?php echo $kat['id']; ?>">
                                <?php echo $kat['icon']; ?> <?php echo temizle($kat['name']); ?>
                                <span style="color: #999; font-size: 0.85rem;">(<?php echo $kat['topic_count']; ?>)</span>
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </aside>
    </div>
</body>
</html>