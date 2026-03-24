<?php
require_once 'config/Database.php';
require_once 'classes/Auth.php';

Auth::checkRole(['pasien']);
$db = Database::getInstance()->getConnection();

$user_id = $_SESSION['user_id'];
$query = "SELECT u.username, u.email, p.* FROM users u 
          LEFT JOIN patients p ON u.id = p.user_id 
          WHERE u.id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$user_id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profil'])) {
    $name = $_POST['name'];
    $birth_date = $_POST['birth_date'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    if ($data['id']) {
        
        $sql = "UPDATE patients SET name = ?, birth_date = ?, address = ?, phone = ? WHERE user_id = ?";
        $stmt_update = $db->prepare($sql);
        $result = $stmt_update->execute([$name, $birth_date, $address, $phone, $user_id]);
    } else {
        
        $sql = "INSERT INTO patients (user_id, name, birth_date, address, phone) VALUES (?, ?, ?, ?, ?)";
        $stmt_insert = $db->prepare($sql);
        $result = $stmt_insert->execute([$user_id, $name, $birth_date, $address, $phone]);
    }

    if ($result) {
        $_SESSION['flash'] = "Profil berhasil diperbarui!";
        header("Location: profil_pasien.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pasien - KlinikCare</title>
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 20px; display: flex; justify-content: center; }
        .profile-card { background: white; width: 100%; max-width: 500px; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .header { border-bottom: 2px solid #eee; margin-bottom: 20px; padding-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
        h2 { color: #2c3e50; margin: 0; font-size: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 13px; color: #666; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        .form-control:read-only { background: #f9f9f9; color: #999; }
        .btn-save { width: 100%; padding: 12px; background: #3498db; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn-save:hover { background: #2980b9; }
        .alert { background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; text-align: center; }
        .btn-back { text-decoration: none; color: #888; font-size: 13px; }
    </style>
</head>
<body>

<div class="profile-card">
    <div class="header">
        <h2>Profil Saya</h2>
        <a href="dashboard_pasien.php" class="btn-back">Kembali</a>
    </div>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username (Akun)</label>
            <input type="text" class="form-control" value="<?= $data['username'] ?>" readonly>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" class="form-control" value="<?= $data['email'] ?>" readonly>
        </div>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="<?= $data['name'] ?? '' ?>" required placeholder="Masukkan nama sesuai KTP">
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="birth_date" class="form-control" value="<?= $data['birth_date'] ?? '' ?>" required>
        </div>

        <div class="form-group">
            <label>No. Telepon / WA</label>
            <input type="text" name="phone" class="form-control" value="<?= $data['phone'] ?? '' ?>" required placeholder="0812xxxx">
        </div>

        <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea name="address" class="form-control" rows="3" required placeholder="Alamat rumah saat ini"><?= $data['address'] ?? '' ?></textarea>
        </div>

        <button type="submit" name="update_profil" class="btn-save">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>