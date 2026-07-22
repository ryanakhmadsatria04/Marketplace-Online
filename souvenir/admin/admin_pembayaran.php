<?php
session_start();
require_once __DIR__ . '/orders.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

// hanya admin dan owner yang boleh melihat halaman ini
if (!in_array($user['role'], ['admin', 'owner'], true)) {
    header('Location: index.php');
    exit;
}

$orders = load_orders();

// hanya admin yang boleh verifikasi pembayaran
if ($user['role'] === 'admin' && isset($_GET['verify'])) {
    $orderId = (int) $_GET['verify'];
    $action = $_GET['action'] ?? '';

    foreach ($orders as &$order) {
        if ($order['id'] === $orderId) {
            if ($action === 'accept') {
                $order['status'] = 'Pembayaran diterima';
                $order['badge'] = 'success';
            } elseif ($action === 'reject') {
                $order['status'] = 'Pembayaran ditolak';
                $order['badge'] = 'danger';
            }
            break;
        }
    }

    save_orders($orders);
    header('Location: admin_pembayaran.php');
    exit;
}

// filter pesanan yang menunggu verifikasi
$pendingPayments = array_filter($orders, function($order) {
    return ($order['status'] ?? '') === 'Menunggu verifikasi';
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Pembayaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-header">
        <div class="admin-logo">Sistem Pemesanan dan Pembayaran Souvenir Online</div>
        <div class="admin-topnav">
            <a href="admin.php">Pesanan</a>
            <a href="admin_produk.php">Produk</a>
            <a href="admin_pembayaran.php">Pembayaran</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar-title">Sidebar</div>
            <nav class="sidebar-nav">
                <a href="admin.php" class="sidebar-link">Pesanan</a>
                <a href="admin_produk.php" class="sidebar-link">Produk</a>
                <a href="admin_pembayaran.php" class="sidebar-link active">Pembayaran</a>
                <a href="logout.php" class="sidebar-link">Logout</a>
            </nav>
        </aside>

        <main class="admin-main">
            <div class="content-card">
                <div class="content-title">Verifikasi Pembayaran</div>
                <?php if (empty($pendingPayments)): ?>
                    <p style="color: #6b7280; font-size: 14px;">Tidak ada pembayaran yang menunggu verifikasi.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Bukti Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingPayments as $order): ?>
                                <tr>
                                    <td><?php echo $order['id']; ?></td>
                                    <td>
                                        <div><?php echo htmlspecialchars($order['pelanggan']); ?></div>
                                        <div style="font-size: 12px; color: #6b7280;"><?php echo htmlspecialchars($order['email'] ?? ''); ?></div>
                                    </td>
                                    <td>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <div><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['qty']; ?></div>
                                        <?php endforeach; ?>
                                    </td>
                                    <td>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></td>
                                    <td><?php echo $order['metode'] === 'bank' ? 'Transfer Bank' : 'QRIS'; ?></td>
                                    <td>
                                        <?php if (!empty($order['bukti'])): ?>
                                            <?php 
                                                // Bersihkan path dari backslash dan pastikan menggunakan forward slash
                                                $buktiPath = str_replace('\\', '/', $order['bukti']);
                                                $buktiPath = ltrim($buktiPath, '/'); // Hapus leading slash jika ada
                                            ?>
                                            <button type="button" 
                                                    class="btn-link" 
                                                    onclick="showBuktiModal('<?php echo htmlspecialchars($buktiPath); ?>', '<?php echo $order['id']; ?>')">
                                                Lihat Bukti
                                            </button>
                                        <?php else: ?>
                                            <span style="font-size: 13px; color: #6b7280;">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['role'] === 'admin'): ?>
                                            <div style="display: flex; gap: 8px;">
                                                <a href="admin_pembayaran.php?verify=<?php echo $order['id']; ?>&action=accept" 
                                                   class="btn-link" 
                                                   style="color: #22c55e; font-weight: 600;"
                                                   onclick="return confirm('Terima pembayaran ini?');">
                                                    ✓ Terima
                                                </a>
                                                <a href="admin_pembayaran.php?verify=<?php echo $order['id']; ?>&action=reject" 
                                                   class="btn-link" 
                                                   style="color: #ef4444; font-weight: 600;"
                                                   onclick="return confirm('Tolak pembayaran ini?');">
                                                    ✗ Tolak
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span style="font-size: 13px; color: #6b7280;">Hanya Admin yang bisa verifikasi</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <div class="content-card" style="margin-top: 24px;">
                <div class="content-title">Riwayat Pembayaran</div>
                <?php
                $verifiedPayments = array_filter($orders, function($order) {
                    return ($order['status'] ?? '') !== 'Menunggu verifikasi';
                });
                ?>
                <?php if (empty($verifiedPayments)): ?>
                    <p style="color: #6b7280; font-size: 14px;">Belum ada riwayat pembayaran.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Bukti</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($verifiedPayments as $order): ?>
                                <tr>
                                    <td><?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['pelanggan']); ?></td>
                                    <td>Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></td>
                                    <td><?php echo $order['metode'] === 'bank' ? 'Transfer Bank' : 'QRIS'; ?></td>
                                    <td>
                                        <?php
                                            $badgeClass = 'badge-info';
                                            if (($order['badge'] ?? '') === 'success') {
                                                $badgeClass = 'badge-success';
                                            } elseif (($order['badge'] ?? '') === 'danger') {
                                                $badgeClass = 'badge-danger';
                                            }
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php echo htmlspecialchars($order['status'] ?? ''); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (!empty($order['bukti'])): ?>
                                            <?php 
                                                // Bersihkan path dari backslash dan pastikan menggunakan forward slash
                                                $buktiPath = str_replace('\\', '/', $order['bukti']);
                                                $buktiPath = ltrim($buktiPath, '/'); // Hapus leading slash jika ada
                                            ?>
                                            <button type="button" 
                                                    class="btn-link" 
                                                    onclick="showBuktiModal('<?php echo htmlspecialchars($buktiPath); ?>', '<?php echo $order['id']; ?>')">
                                                Lihat
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Modal untuk melihat bukti pembayaran -->
    <div id="buktiModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Bukti Pembayaran - Pesanan #<span id="modalOrderId"></span></h3>
                <span class="modal-close" onclick="closeBuktiModal()">&times;</span>
            </div>
            <div class="modal-body">
                <img id="modalBuktiImage" src="" alt="Bukti Pembayaran" style="max-width: 100%; height: auto; border-radius: 8px; display: block; margin: 0 auto;" onerror="this.onerror=null; this.src=''; this.alt='Gambar tidak dapat dimuat'; this.style.display='none'; document.getElementById('modalError').style.display='block';">
                <div id="modalError" style="display: none; padding: 20px; text-align: center; color: #ef4444;">
                    <p>Gambar bukti pembayaran tidak dapat dimuat.</p>
                    <p style="font-size: 12px; color: #6b7280;">Path: <span id="modalErrorPath"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <a id="modalDownloadLink" href="" download class="btn-secondary">Download</a>
                <button type="button" class="btn-secondary" onclick="closeBuktiModal()" style="background-color: #6b7280;">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function showBuktiModal(buktiPath, orderId) {
            document.getElementById('modalOrderId').textContent = orderId;
            document.getElementById('modalError').style.display = 'none';
            document.getElementById('modalErrorPath').textContent = buktiPath;
            
            // Pastikan path benar - untuk XAMPP, path relatif dari root folder souvenir
            let imagePath = buktiPath;
            // Jika path tidak dimulai dengan http atau /, gunakan path relatif
            if (!imagePath.startsWith('http') && !imagePath.startsWith('//')) {
                // Untuk XAMPP, jika folder adalah souvenir, path sudah benar
                // Tapi pastikan tidak ada backslash
                imagePath = imagePath.replace(/\\/g, '/');
            }
            
            console.log('Loading image from:', imagePath); // Debug
            
            const img = document.getElementById('modalBuktiImage');
            img.src = imagePath;
            img.style.display = 'block';
            img.onerror = function() {
                console.error('Failed to load image:', imagePath); // Debug
                this.style.display = 'none';
                document.getElementById('modalError').style.display = 'block';
            };
            
            document.getElementById('modalDownloadLink').href = imagePath;
            document.getElementById('buktiModal').style.display = 'flex';
        }

        function closeBuktiModal() {
            document.getElementById('buktiModal').style.display = 'none';
        }

        // Tutup modal saat klik di luar
        window.onclick = function(event) {
            const modal = document.getElementById('buktiModal');
            if (event.target === modal) {
                closeBuktiModal();
            }
        }
    </script>
</body>
</html>

