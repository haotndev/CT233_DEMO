<?php
$host = 'localhost';
$db   = '';
$user = '';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,      
    PDO::ATTR_EMULATE_PREPARES   => false,                
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo "❌ Lỗi kết nối: " . $e->getMessage();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name && $email) {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
            $stmt->execute([$name, $email]);
            $message = "✅ Đã thêm người dùng: $name";
        } catch (PDOException $e) {
            $message = "❌ Lỗi: " . $e->getMessage();
        }
    } else {
        $message = "⚠️ Vui lòng nhập đủ thông tin!";
    }
}
$users = $pdo->query("SELECT id, name, email, created_at FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 700px;
            margin: 40px auto;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 { color: #333; }
        form {
            margin-bottom: 20px;
            background: white;
            padding: 15px;
            border-radius: 8px;
        }
        input[type=text], input[type=email] {
            padding: 8px;
            margin: 6px 0;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #0056b3; }
        .msg { margin-bottom: 10px; color: #007700; font-weight: bold; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
    </style>
</head>
<body>
    <h2>Thêm người dùng mới</h2>

    <?php if (!empty($message)) echo "<div class='msg'>$message</div>"; ?>

    <form method="POST">
        <label>Tên:</label>
        <input type="text" name="name" placeholder="Nhập tên người dùng" required>
        <label>Email:</label>
        <input type="email" name="email" placeholder="Nhập email" required>
        <button type="submit">➕ Thêm người dùng</button>
    </form>

    <h2>Danh sách người dùng</h2>
    <table>
        <tr>
            <th>ID</th><th>Tên</th><th>Email</th><th>Ngày tạo</th>
        </tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u['id']) ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

