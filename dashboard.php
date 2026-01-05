<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Database Configuration
define(constant_name: 'DB_HOST', value: 'localhost');
define(constant_name: 'DB_USER', value: 'mobieaexpertadmin');
define(constant_name: 'DB_PASS', value: 'mobieaadmin2003');
define(constant_name: 'DB_NAME', value: 'mobiea');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
$messageType = '';

// Handle account activation/deactivation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $adminId = intval($_POST['admin_id']);
    $action = $_POST['action'];
    
    if ($action === 'activate') {
        $stmt = $conn->prepare("UPDATE admins SET status = 'active' WHERE id = ?");
        $stmt->bind_param("i", $adminId);
        if ($stmt->execute()) {
            $message = "Account activated successfully!";
            $messageType = 'success';
        }
        $stmt->close();
    } elseif ($action === 'deactivate') {
        $stmt = $conn->prepare("UPDATE admins SET status = 'inactive' WHERE id = ?");
        $stmt->bind_param("i", $adminId);
        if ($stmt->execute()) {
            $message = "Account deactivated successfully!";
            $messageType = 'success';
        }
        $stmt->close();
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
        $stmt->bind_param("i", $adminId);
        if ($stmt->execute()) {
            $message = "Account deleted successfully!";
            $messageType = 'success';
        }
        $stmt->close();
    }
}

// Fetch all admins
$result = $conn->query("SELECT * FROM admins ORDER BY created_at DESC");
$admins = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $admins[] = $row;
    }
}

// Get statistics
$stats = [];
$stats['total'] = $conn->query("SELECT COUNT(*) as count FROM admins")->fetch_assoc()['count'];
$stats['active'] = $conn->query("SELECT COUNT(*) as count FROM admins WHERE status = 'active'")->fetch_assoc()['count'];
$stats['pending'] = $conn->query("SELECT COUNT(*) as count FROM admins WHERE status = 'pending'")->fetch_assoc()['count'];
$stats['inactive'] = $conn->query("SELECT COUNT(*) as count FROM admins WHERE status = 'inactive'")->fetch_assoc()['count'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobi EA Expert - Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #0a0a0a;
            color: #fff;
            min-height: 100vh;
        }
        
        .header {
            background: #1a1a1a;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #2a2a2a;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2d5016;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-name {
            font-size: 14px;
            color: #ddd;
        }
        
        .logout-btn {
            padding: 8px 20px;
            background: #dc2626;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        
        .logout-btn:hover {
            background: #b91c1c;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .page-title {
            font-size: 32px;
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: #1a1a1a;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #2a2a2a;
        }
        
        .stat-label {
            font-size: 14px;
            color: #999;
            margin-bottom: 10px;
        }
        
        .stat-value {
            font-size: 36px;
            font-weight: bold;
        }
        
        .stat-card.total .stat-value { color: #3b82f6; }
        .stat-card.active .stat-value { color: #22c55e; }
        .stat-card.pending .stat-value { color: #f59e0b; }
        .stat-card.inactive .stat-value { color: #ef4444; }
        
        .table-container {
            background: #1a1a1a;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #2a2a2a;
        }
        
        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid #2a2a2a;
        }
        
        .table-title {
            font-size: 20px;
            font-weight: 600;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #0a0a0a;
        }
        
        th {
            padding: 15px 25px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 20px 25px;
            border-top: 1px solid #2a2a2a;
        }
        
        tbody tr {
            transition: background 0.2s;
        }
        
        tbody tr:hover {
            background: #222;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-active {
            background: #22c55e33;
            color: #22c55e;
        }
        
        .status-pending {
            background: #f59e0b33;
            color: #f59e0b;
        }
        
        .status-inactive {
            background: #ef444433;
            color: #ef4444;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: opacity 0.2s;
        }
        
        .action-btn:hover {
            opacity: 0.8;
        }
        
        .btn-activate {
            background: #22c55e;
            color: #fff;
        }
        
        .btn-deactivate {
            background: #f59e0b;
            color: #fff;
        }
        
        .btn-delete {
            background: #ef4444;
            color: #fff;
        }
        
        .btn-view {
            background: #3b82f6;
            color: #fff;
        }
        
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            font-size: 16px;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        
        .modal.show {
            display: flex;
        }
        
        .modal-content {
            background: #1a1a1a;
            padding: 30px;
            border-radius: 10px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #2a2a2a;
        }
        
        .modal-title {
            font-size: 20px;
            font-weight: 600;
        }
        
        .close-btn {
            background: none;
            border: none;
            color: #999;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .close-btn:hover {
            color: #fff;
        }
        
        .detail-row {
            margin-bottom: 15px;
        }
        
        .detail-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .detail-value {
            font-size: 14px;
            color: #fff;
            word-break: break-word;
        }
        
        .file-link {
            color: #3b82f6;
            text-decoration: none;
        }
        
        .file-link:hover {
            text-decoration: underline;
        }
        
        .message-banner {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: none;
        }
        
        .message-banner.show {
            display: block;
        }
        
        .message-banner.success {
            background: #22c55e33;
            color: #22c55e;
            border: 1px solid #22c55e;
        }
        
        .message-banner.error {
            background: #ef444433;
            color: #ef4444;
            border: 1px solid #ef4444;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 10px;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="logo">Mobi EA Expert</div>
        </div>
        <div class="user-info">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if (!empty($message)): ?>
        <div class="message-banner show <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>
        
        <h1 class="page-title">Admin Dashboard</h1>
        
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-label">Total Admins</div>
                <div class="stat-value"><?php echo $stats['total']; ?></div>
            </div>
            <div class="stat-card active">
                <div class="stat-label">Active</div>
                <div class="stat-value"><?php echo $stats['active']; ?></div>
            </div>
            <div class="stat-card pending">
                <div class="stat-label">Pending</div>
                <div class="stat-value"><?php echo $stats['pending']; ?></div>
            </div>
            <div class="stat-card inactive">
                <div class="stat-label">Inactive</div>
                <div class="stat-value"><?php echo $stats['inactive']; ?></div>
            </div>
        </div>
        
        <div class="table-container">
            <div class="table-header">
                <h2 class="table-title">All Admins</h2>
            </div>
            
            <?php if (count($admins) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Display Name</th>
                        <th>Account Type</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $admin): ?>
                    <tr>
                        <td><?php echo $admin['id']; ?></td>
                        <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($admin['email']); ?></td>
                        <td><?php echo htmlspecialchars($admin['display_name']); ?></td>
                        <td><?php echo ucfirst($admin['account_type']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $admin['status']; ?>">
                                <?php echo ucfirst($admin['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($admin['created_at'])); ?></td>
                        <td>
                            <div class="actions">
                                <button class="action-btn btn-view" onclick="viewDetails(<?php echo $admin['id']; ?>)">
                                    View
                                </button>
                                <?php if ($admin['status'] !== 'active'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                    <input type="hidden" name="action" value="activate">
                                    <button type="submit" class="action-btn btn-activate">Activate</button>
                                </form>
                                <?php endif; ?>
                                
                                <?php if ($admin['status'] === 'active'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                    <input type="hidden" name="action" value="deactivate">
                                    <button type="submit" class="action-btn btn-deactivate">Deactivate</button>
                                </form>
                                <?php endif; ?>
                                
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this account?');">
                                    <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="action-btn btn-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">No admins found</div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Admin Details</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>
    
    <script>
        const adminsData = <?php echo json_encode($admins); ?>;
        
        function viewDetails(id) {
            const admin = adminsData.find(a => a.id === id);
            if (!admin) return;
            
            const modalBody = document.getElementById('modalBody');
            modalBody.innerHTML = `
                <div class="detail-row">
                    <div class="detail-label">Full Name</div>
                    <div class="detail-value">${admin.full_name}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Display Name</div>
                    <div class="detail-value">${admin.display_name}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">${admin.email}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">WhatsApp</div>
                    <div class="detail-value">${admin.whatsapp || 'Not provided'}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Instagram</div>
                    <div class="detail-value">${admin.instagram ? `<a href="${admin.instagram}" target="_blank" class="file-link">${admin.instagram}</a>` : 'Not provided'}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">TikTok</div>
                    <div class="detail-value">${admin.tiktok ? `<a href="${admin.tiktok}" target="_blank" class="file-link">${admin.tiktok}</a>` : 'Not provided'}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Telegram</div>
                    <div class="detail-value">${admin.telegram ? `<a href="${admin.telegram}" target="_blank" class="file-link">${admin.telegram}</a>` : 'Not provided'}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">MT4/MT5 File</div>
                    <div class="detail-value">${admin.mt_file ? `<a href="uploads/${admin.mt_file}" target="_blank" class="file-link">${admin.mt_file}</a>` : 'Not uploaded'}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Account Type</div>
                    <div class="detail-value">${admin.account_type.charAt(0).toUpperCase() + admin.account_type.slice(1)}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="status-badge status-${admin.status}">
                            ${admin.status.charAt(0).toUpperCase() + admin.status.slice(1)}
                        </span>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Registered Date</div>
                    <div class="detail-value">${new Date(admin.created_at).toLocaleString()}</div>
                </div>
            `;
            
            document.getElementById('detailModal').classList.add('show');
        }
        
        function closeModal() {
            document.getElementById('detailModal').classList.remove('show');
        }
        
        // Close modal when clicking outside
        document.getElementById('detailModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>