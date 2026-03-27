<?php
require_once 'config.php';
adminKontrol();


$toplam_kullanici = $baglanti->query("SELECT COUNT(*) as toplam FROM users")->fetch_assoc()['toplam'];
$toplam_konu = $baglanti->query("SELECT COUNT(*) as toplam FROM topics")->fetch_assoc()['toplam'];
$toplam_yanit = $baglanti->query("SELECT COUNT(*) as toplam FROM replies")->fetch_assoc()['toplam'];
$toplam_kategori = $baglanti->query("SELECT COUNT(*) as toplam FROM categories")->fetch_assoc()['toplam'];

$kullanicilar = $baglanti->query("SELECT * FROM users ORDER BY created_at DESC");

$konular = $baglanti->query("SELECT t.*, u.username, c.name as kategori FROM topics t JOIN users u ON t.user_id = u.id JOIN categories c ON t.category_id = c.id ORDER BY t.created_at DESC LIMIT 20");

$mesaj = "";

if (isset($_GET['action']) && isset($_GET['user_id'])) {
    $action = $_GET['action'];
    $user_id = intval($_GET['user_id']);
    
    if ($action == 'ban') {
        $baglanti->query("UPDATE users SET is_active = 0 WHERE id = $user_id");
        $mesaj = "Kullanıcı yasaklandı!";
    } elseif ($action == 'unban') {
        $baglanti->query("UPDATE users SET is_active = 1 WHERE id = $user_id");
        $mesaj = "Kullanıcı aktifleştirildi!";
    } elseif ($action == 'delete_user') {
        $baglanti->query("DELETE FROM users WHERE id = $user_id");
        $mesaj = "Kullanıcı silindi!";
    }
    header("Location: admin_panel.php"); exit;
}

if (isset($_GET['delete_topic'])) {
    $topic_id = intval($_GET['delete_topic']);
    $baglanti->query("DELETE FROM topics WHERE id = $topic_id");
    $mesaj = "Konu silindi!";
  header("Location: admin_panel.php"); exit;
}

if (isset($_GET['pin_topic'])) {
    $topic_id = intval($_GET['pin_topic']);
    $baglanti->query("UPDATE topics SET is_pinned = IF(is_pinned = 0, 1, 0) WHERE id = $topic_id");
   header("Location: admin_panel.php"); exit;
}

if (isset($_GET['lock_topic'])) {
    $topic_id = intval($_GET['lock_topic']);
    $baglanti->query("UPDATE topics SET is_locked = IF(is_locked = 0, 1, 0) WHERE id = $topic_id");
   header("Location: admin_panel.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli | HocaUçmaz</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .navbar {
            background: #2c3e50;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .navbar-links a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
        }

        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #3498db;
        }

        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .card h2 {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #3498db;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .btn {
            padding: 0.4rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
            margin: 0 0.2rem;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-warning {
            background: #f39c12;
            color: white;
        }

        .btn-info {
            background: #3498db;
            color: white;
        }

        .badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .alert {
            padding: 1rem;
            background: #d4edda;
            color: #155724;
            border-radius: 8px
            margin-bottom: 1.5rem;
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
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .tab.active {
            background: #3498db;
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            table {
                font-size: 0.9rem;
            }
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

        function confirmDelete(message) {
            return confirm(message);
        }
    </script>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">⚙️ Yönetim Paneli</div>
        <div class="navbar-links">
            <a href="anasayfa.php">🏠 Ana Sayfa</a>
            <a href="logout.php">🚪 Çıkış</a>
        </div>
    </nav>

    <div class="container">
        <?php if ($mesaj): ?>
            <div class="alert"><?php echo $mesaj; ?></div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $toplam_kullanici; ?></div>
                <div class="stat-label">👥 Toplam Kullanıcı</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $toplam_konu; ?></div>
                <div class="stat-label">📝 Toplam Konu</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $toplam_yanit; ?></div>
                <div class="stat-label">💬 Toplam Yanıt</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $toplam_kategori; ?></div>
                <div class="stat-label">📂 Kategori</div>
            </div>
        </div>

        <div class="tabs">
            <button class="tab active" onclick="showTab('kullanicilar')">👥 Kullanıcılar</button>
            <button class="tab" onclick="showTab('konular')">📝 Konular</button>
        </div>

        <div id="kullanicilar" class="tab-content active">
            <div class="card">
                <h2>👥 Kullanıcı Yönetimi</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kullanıcı Adı</th>
                            <th>E-posta</th>
                            <th>Rol</th>
                            <th>Durum</th>
                            <th>Konu</th>
                            <th>Yanıt</th>
                            <th>Kayıt Tarihi</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $kullanicilar->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo temizle($user['username']); ?></td>
                                <td><?php echo temizle($user['email']); ?></td>
                                <td>
                                    <?php if ($user['user_role'] == 'admin'): ?>
                                        <span class="badge badge-warning">Admin</span>
                                    <?php else: ?>
                                        <span class="badge badge-info">Üye</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($user['is_active'] == 1): ?>
                                        <span class="badge badge-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Yasaklı</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $user['post_count']; ?></td>
                                <td><?php echo $user['reply_count']; ?></td>
                                <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <?php if ($user['user_role'] != 'admin'): ?>
                                        <?php if ($user['is_active'] == 1): ?>
                                            <a href="?action=ban&user_id=<?php echo $user['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Bu kullanıcıyı yasaklamak istediğinizden emin misiniz?')">🚫 Yasakla</a>
                                        <?php else: ?>
                                            <a href="?action=unban&user_id=<?php echo $user['id']; ?>" class="btn btn-success">✅ Aktifleştir</a>
                                        <?php endif; ?>
                                        <a href="?action=delete_user&user_id=<?php echo $user['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Bu kullanıcıyı kalıcı olarak silmek istediğinizden emin misiniz?')">🗑️ Sil</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="konular" class="tab-content">
            <div class="card">
                <h2>📝 Konu Yönetimi</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Başlık</th>
                            <th>Yazar</th>
                            <th>Kategori</th>
                            <th>Görüntülenme</th>
                            <th>Yanıt</th>
                            <th>Durum</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($konu = $konular->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $konu['id']; ?></td>
                                <td>
                                    <a href="konu_detay.php?id=<?php echo $konu['id']; ?>" target="_blank">
                                        <?php echo temizle(mb_substr($konu['title'], 0, 50)); ?>
                                    </a>
                                </td>
                                <td><?php echo temizle($konu['username']); ?></td>
                                <td><?php echo temizle($konu['kategori']); ?></td>
                                <td><?php echo $konu['views']; ?></td>
                                <td><?php echo $konu['reply_count']; ?></td>
                                <td>
                                    <?php if ($konu['is_pinned']): ?>
                                        <span class="badge badge-warning">📌 Sabit</span>
                                    <?php endif; ?>
                                    <?php if ($konu['is_locked']): ?>
                                        <span class="badge badge-danger">🔒 Kilitli</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?pin_topic=<?php echo $konu['id']; ?>" class="btn btn-warning">
                                        <?php echo $konu['is_pinned'] ? '📌' : '📍'; ?>
                                    </a>
                                    <a href="?lock_topic=<?php echo $konu['id']; ?>" class="btn btn-info">
                                        <?php echo $konu['is_locked'] ? '🔓' : '🔒'; ?>
                                    </a>
                                    <a href="?delete_topic=<?php echo $konu['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Bu konuyu silmek istediğinizden emin misiniz?')">🗑️</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>