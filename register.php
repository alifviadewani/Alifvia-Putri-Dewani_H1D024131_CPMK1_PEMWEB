<?php
require_once 'config/Database.php';
$db = Database::getInstance()->getConnection();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; 
    $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$user, $pass, $role]);
        header("Location: login.php");
    } catch(Exception $e) { $error = "Username sudah terdaftar!"; }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container" style="max-width: 400px;">
    <h2>Daftar Akun</h2>
    <?php if($error) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST">
        <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <div class="form-group">
            <label>Daftar Sebagai</label>
            <select name="role">
                <option value="pasien">Pasien</option>
                <option value="dokter">Dokter</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit">Registrasi</button>
    </form>
</div>
</body>
</html>