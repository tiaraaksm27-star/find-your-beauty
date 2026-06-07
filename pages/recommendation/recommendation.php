<?php 
require('../../components/header.php');   
require_once __DIR__ . '/../../function/function.php';

// Ambil produk dengan rating tertinggi dan jumlah review terbanyak
$result = query(" SELECT p.id_produk, p.nama_produk, p.jenis_kulit, p.foto_produk,
  COUNT(r.id_review) AS jumlah_review, AVG(r.rating) AS rata_rating
  FROM review r INNER JOIN produk p ON p.id_produk = r.id_produk
  GROUP BY p.id_produk HAVING jumlah_review >= 1
  ORDER BY rata_rating DESC, jumlah_review DESC LIMIT 6");
?>

<!-- Main content -->
<main class="flex-grow max-w-7xl mx-auto px-3 py-6">
  <h2 class="font-playfair italic font-bold text-center text-sm sm:text-base text-[#3a3a3a] mb-6 border-t border-b border-[#3a3a3a] py-2">
    Best Recommendation Products This Month
  </h2>
  <section class="grid grid-cols-1 sm:grid-cols-3 gap-6">
    <?php foreach($result as $row) : ?>
      <a href="/find-your-beauty/pages/products/detail/detail-product.php?id_produk=<?= $row["id_produk"] ?>" class="no-underline text-inherit">
        <article class="bg-[#ede9d0] rounded-lg p-4 flex flex-col items-center text-center hover:shadow-lg transition-shadow duration-200">
          <img class="mb-3" height="120" width="80"
               src="../admin/foto_produk/<?= htmlspecialchars($row['foto_produk']) ?>" 
               alt="<?= htmlspecialchars($row['nama_produk']) ?>" />

          <h3 class="font-bold text-xs leading-tight">
            <?= htmlspecialchars($row["nama_produk"]) ?>
          </h3>

          <p class="text-[10px] mt-1">
            Jenis Kulit:<br/>
            <b><?= htmlspecialchars($row["jenis_kulit"]) ?></b>
          </p>

          <p class="text-xs mt-1 text-yellow-600">
            Rating: <?= number_format($row["rata_rating"], 1) ?> ⭐
          </p>

          <p class="text-xs text-gray-500">
            <?= $row["jumlah_review"] ?> review
          </p>
        </article>
      </a>
    <?php endforeach ?>
  </section>
</main>

<?php 
require('../../components/footer.php');
?>
