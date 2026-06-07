<?php 
include_once('../../components/header.php'); 
include_once('../../function/function.php');

// Ambil semua review & user terkait
$query = "SELECT review.*, user.username, user.foto, produk.nama_produk, produk.foto_produk, produk.id_produk
          FROM review INNER JOIN user ON user.id_user = review.id_user
          INNER JOIN produk ON produk.id_produk = review.id_produk
          WHERE produk.id_produk IS NOT NULL";
$result = query($query);

// Ambil Top 3 Members (user paling banyak kasih review)
$topMembers = query("SELECT user.id_user, user.username, user.foto, COUNT(review.id_review) AS total_review
                     FROM user INNER JOIN review ON review.id_user = user.id_user
                     GROUP BY user.id_user ORDER BY total_review DESC LIMIT 3");
?>

<!-- Thin horizontal lines below nav -->
<div class="max-w-7xl mx-auto px-4 mt-1">
  <div class="border-t border-gray-300"></div>
  <div class="border-t border-gray-200 mt-0.5"></div>
</div>
</header>

<!-- Banner image area -->
<section class="bg-[#f3f0d7] max-w-7xl mx-auto px-4 py-6">
  <img alt="Illustration" class="w-full max-w-[600px] mx-auto" height="150"
       src="https://storage.googleapis.com/a1aa/image/b2e014ab-1884-4ac6-895b-808add0cba0e.jpg" width="600"/>
</section>

<!-- Main content -->
<main class="max-w-7xl mx-auto px-4 py-6 flex flex-col lg:flex-row gap-6">
  <!-- Left content: Trending Reviews -->
  <section class="flex-1">
    <h2 class="text-[15px] font-semibold italic font-serif mb-3 border-b border-gray-300 pb-1" style="font-family: 'Playfair Display', serif;">
      Trending Reviews

    <!-- Review cards -->
    <?php foreach ($result as $row) : ?>
  <article class="border border-gray-200 rounded-md p-4 mb-6 flex gap-4 max-w-[600px]">
    <a href="../products/detail/detail-product.php?id_produk=<?= $row['id_produk'] ?>">
      <img alt="<?= htmlspecialchars($row['nama_produk']) ?>" class="w-[100px] h-[100px] object-contain rounded"
           height="100" src="../admin/foto_produk/<?= $row['foto_produk'] ?>" width="100"/></a>
        <div class="flex-1 text-[11px] font-sans text-gray-900">
          <div class="flex items-center gap-2 mb-1">
            <img class="w-7 h-7 rounded-full object-cover"
                 src="<?= !empty($row['foto']) ? '../admin/foto/' . $row['foto'] : '../admin/foto/default-user.png' ?>" 
                 height="30" width="30"/>
            <span class="font-semibold text-[12px]">
              <?= htmlspecialchars($row['username']) ?>
            </span>
          </div>
          <p class="text-[10px] text-gray-600 mb-1">
            normal, sensitive
          </p>
          <p class="text-[12px] mb-1 text-red-600">
            <?= str_repeat('❤️', $row['rating']) ?>
          </p>
          <p class="flex items-center gap-1 text-[11px] text-gray-700 mb-1">
            <i class="fas fa-check-circle text-[#4f5730]"></i>
            <em>Recommendation</em>
          </p>
          <p class="text-[11px]">
            <?= htmlspecialchars($row['komentar']) ?>
          </p>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <!-- Right content: Top Members -->
  <aside class="w-full max-w-xs bg-white border border-gray-200 rounded-md p-4 text-[11px] font-sans text-gray-900">
    <h3 class="text-[13px] font-semibold italic font-serif mb-4" style="font-family: 'Playfair Display', serif;">
      Top Members
    </h3>
    <ul class="space-y-4">
      <?php foreach ($topMembers as $member): ?>
        <li class="flex items-center justify-between gap-3">
          <div class="flex items-center gap-2">
            <img class="w-7 h-7 rounded-full object-cover"
                 src="<?= !empty($member['foto']) ? '../admin/foto/' . $member['foto'] : '../admin/foto/default-user.png' ?>" 
                 width="30" height="30"
                 alt="Profile picture of <?= htmlspecialchars($member['username']) ?>" />
            <div class="flex flex-col">
              <span>@<?= htmlspecialchars($member['username']) ?></span>
              <span class="text-[10px] text-gray-500"><?= $member['total_review'] ?> reviews</span>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </aside>
</main>

<?php include_once('../../components/footer.php'); ?>
