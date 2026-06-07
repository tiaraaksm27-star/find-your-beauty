<?php
require('../../components/header.php');
require_once __DIR__ . '/../../function/function.php';

if (!isset($_SESSION['id_user'])) {
    echo "<script>
        alert('Silakan login terlebih dahulu!');
        window.location.href = '../register/login.php';
    </script>";
    exit;
}

$idUser = $_SESSION['id_user'];
$user = query("SELECT * FROM user WHERE id_user = '$idUser'")[0];

// Simpan data saat form disubmit
if (isset($_POST['simpan'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);

    $foto = $user['foto'];
    if ($_FILES['foto']['error'] === 0) {
        $tmpName = $_FILES['foto']['tmp_name'];
        $namaFile = $_FILES['foto']['name'];
        $ext = pathinfo($namaFile, PATHINFO_EXTENSION);
        $namaBaru = uniqid() . '.' . $ext;
        move_uploaded_file($tmpName, '../admin/foto/' . $namaBaru);
        $foto = $namaBaru;
    }

    $query = "UPDATE user SET 
                nama = '$nama', 
                username = '$username', 
                email = '$email', 
                foto = '$foto' 
              WHERE id_user = '$idUser'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            alert('Profil berhasil diperbarui!');
            window.location.href = 'profile.php';
        </script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan perubahan.');</script>";
    }
}
?>

<main class="max-w-xl mx-auto px-4 py-10 text-[#4a5523] bg-[#f9f7f0]">
    <h1 class="text-xl font-semibold mb-6">Edit Profil</h1>
    <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
        <div>
            <label class="block text-sm mb-1">Nama</label>
            <input type="text" name="nama" value="<?= $user['nama'] ?>" required class="w-full p-2 border rounded" />
        </div>
        <div>
            <label class="block text-sm mb-1">Username</label>
            <input type="text" name="username" value="<?= $user['username'] ?>" required class="w-full p-2 border rounded" />
        </div>
        <div>
            <label class="block text-sm mb-1">Email</label>
            <input type="email" name="email" value="<?= $user['email'] ?>" required class="w-full p-2 border rounded" />
        </div>
        <div>
            <label class="block text-sm mb-1">Foto</label>
            <input type="file" name="foto" class="w-full" />
            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti foto.</p>
        </div>
        <div class="mt-4">
            <button type="submit" name="simpan" class="bg-[#4a5523] text-white px-6 py-2 rounded-full">
                Simpan Perubahan
            </button>
            <a href="profile.php" class="ml-4 text-sm text-[#4a5523] underline">Batal</a>
        </div>
    </form>
</main>


<?php
// require('../../components/footer.php');
?>
