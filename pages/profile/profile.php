<?php 
require('../../components/header.php');
require_once __DIR__ . '/../../function/function.php';

if (!isset($_SESSION['id_user']) || !isset($_SESSION['level'])) {
  echo "<script>
    alert('Silakan login terlebih dahulu!');
    window.location.href = '/find-your-beauty/pages/register/login.php';
  </script>";
  exit;
} else {
  $idUser = $_SESSION["id_user"];
  $user = query("SELECT * FROM user WHERE id_user = '$idUser'")[0];

  // Ambil jumlah review user
  $jumlahReview = query("SELECT COUNT(*) as total FROM review WHERE id_user = '$idUser'")[0]['total'];

  // Ambil jumlah wishlist user
  $jumlahWishlist = query("SELECT COUNT(*) as total FROM wishlist WHERE id_user = '$idUser'")[0]['total'];

  // Ambil jumlah forum yang diikuti user (contoh: tabel forum_follow)
  $jumlahForum = query("SELECT COUNT(DISTINCT id_forum) as total FROM komentar_forum WHERE id_user = '$idUser'")[0]['total'];
}
?>

<main class="flex-grow flex flex-col sm:flex-row max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 bg-[#f9f7f0]">
  <!-- Sidebar -->
  <aside class="bg-[#4a5523] w-full sm:w-48 text-[#f9f7f0] py-8 px-6 flex flex-col space-y-8">
    <a href="profile.php" class="flex items-center space-x-3 text-sm font-normal">
      <i class="fas fa-user text-lg"></i>
      <span>My Profil</span>
    </a>
    <a href="edit_profile.php" class="flex items-center space-x-3 text-sm font-normal">
      <i class="fas fa-edit text-lg"></i>
      <span>Edit Profil</span>
    </a>
    <a href="../wishlist/wishlist.php" class="flex items-center space-x-3 text-sm font-normal">
      <i class="fas fa-heart text-lg"></i>
      <span>Wishlist</span>
    </a>
  </aside>

  <!-- Profile Content -->
  <section class="flex-grow py-8 px-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-6 sm:space-y-0">
      <div class="flex items-center space-x-6">
        <img 
          alt="Portrait of user" 
          class="rounded-full w-16 h-16 object-cover" 
          height="64" 
          width="64"
          src="<?= !empty($user['foto']) ? '../admin/foto/' . $user['foto'] : '../admin/foto/default-user.png' ?>"
        />
        <div>
          <p class="text-sm font-normal">
            <?= $user["nama"] ?>
          </p>
          <span class="inline-block bg-[#f9f7f0] text-xs text-[#4a5523] px-3 py-1 rounded-full font-normal mt-1">
            @<?= $user["username"] ?>
          </span>
        </div>
      </div>
    </div>

    <!-- Info Ringkasan -->
    <div class="mt-8 flex flex-wrap justify-start gap-10 max-w-3xl text-xs font-normal text-[#4a5523]">
      <div class="flex flex-col items-center px-4">
        <span>Reviews</span>
        <span class="mt-1"><?= $jumlahReview ?></span>
      </div>
      <div class="border-l border-[#4a5523] h-6"></div>
      <div class="flex flex-col items-center px-4">
        <span>Wishlist</span>
        <span class="mt-1"><?= $jumlahWishlist ?></span>
      </div>
      <div class="border-l border-[#4a5523] h-6"></div>
      <div class="flex flex-col items-center px-4">
        <span>Forum</span>
        <span class="mt-1"><?= $jumlahForum ?></span>
      </div>
    </div>
  </section>
</main>

<div class="bg-[#f9f7f0] h-16"></div>
<?php 
// require('../../components/footer.php');
?>
