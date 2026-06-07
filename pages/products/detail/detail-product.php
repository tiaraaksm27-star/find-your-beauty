<?php
require('../../../components/header.php');
require_once __DIR__ . '/../../../function/function.php';

if (!isset($_GET["id_produk"])) {
    echo "<script>alert('Produk tidak ditemukan'); window.location.href = '../../produk/index.php';</script>";
    exit;
}

$produk = $_GET["id_produk"];
$result = query("SELECT * FROM produk WHERE id_produk = '$produk'")[0];
$idUser = $_SESSION["id_user"] ?? null;

// Tambah ke wishlist
if (isset($_POST["submit"])) {
    if (!$idUser) {
        echo "<script>
            alert('Silakan login terlebih dahulu untuk menambahkan wishlist!');
            window.location.href = '/find-your-beauty/pages/register/login.php';
        </script>";
        exit;
    }

    $wishlist = mysqli_query($koneksi, "SELECT * FROM wishlist WHERE id_user = '$idUser' AND id_produk = '$produk'");
    if (mysqli_num_rows($wishlist) == 0) {
        mysqli_query($koneksi, "INSERT INTO wishlist (id_user, id_produk) VALUES ('$idUser', '$produk')");
        if (mysqli_affected_rows($koneksi) > 0) {
            echo "<script>
                alert('Berhasil menambahkan ke wishlist!');
                window.location.href = '../../wishlist/wishlist.php';
            </script>";
        }
    } else {
        echo "<script>alert('Produk sudah ada di wishlist!');</script>";
    }
}

// Tambah Review
if (isset($_POST["submit_review"])) {
    if ($idUser) {
        // Cek apakah user sudah review produk ini
        $cekReview = mysqli_query($koneksi, "SELECT * FROM review WHERE id_user = '$idUser' AND id_produk = '$produk'");
        
        if (mysqli_num_rows($cekReview) > 0) {
            echo "<script>
                alert('Kamu sudah memberikan review untuk produk ini!');
                window.location.href = 'detail-product.php?id_produk=$produk';
            </script>";
            exit;
        }

        $rating = $_POST["rating"];
        $komentar = mysqli_real_escape_string($koneksi, $_POST["komentar"]);
        $tanggal = date("Y-m-d");

        mysqli_query($koneksi, "INSERT INTO review (id_user, id_produk, rating, komentar, tanggal_review) 
            VALUES ('$idUser', '$produk', '$rating', '$komentar', '$tanggal')");

        if (mysqli_affected_rows($koneksi) > 0) {
            echo "<script>
                alert('Review berhasil ditambahkan!');
                window.location.href = 'detail-product.php?id_produk=$produk';
            </script>";
            exit;
        } else {
            echo "<script>alert('Gagal menambahkan review!');</script>";
        }
    }
}

// Ambil semua review produk
$review = query("SELECT review.*, user.username, user.foto, user.jenis_kulit FROM review
                INNER JOIN user ON review.id_user = user.id_user
                WHERE review.id_produk = '$produk'");

// Hitung statistik
$jumlahReview = count($review);
$totalRating = array_sum(array_column($review, 'rating'));
$rataRating = $jumlahReview > 0 ? round($totalRating / $jumlahReview, 1) : 0;
$rekomendasi = 0;
foreach ($review as $r) {
    if ($r['rating'] >= 4) {
        $rekomendasi++;
    }
}
$persenRekomendasi = $jumlahReview > 0 ? round(($rekomendasi / $jumlahReview) * 100) : 0;
?>

<!-- HTML MULAI -->
<main class="flex-grow max-w-5xl mx-auto px-4 sm:px-6 md:px-10 py-6">
    <a href="javascript:history.back()" class="inline-block mb-4 bg-[#4a503d] text-[#d9d9c3] text-xs font-semibold rounded-full px-4 py-1 hover:bg-[#3a3a2e] transition">← Back</a>

    <section class="flex flex-col md:flex-row md:space-x-10">
        <!-- Gambar Produk -->
        <div class="flex-shrink-0 w-40 sm:w-48 md:w-56">
            <img src="../../admin/foto_produk/<?= $result['foto_produk'] ?>" class="w-full h-auto object-contain" />
        </div>

        <!-- Detail Produk -->
        <div class="flex-1">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
                <div>
                    <h2 class="text-xl font-semibold"><?= $result["brand_produk"] ?></h2>
                    <p class="text-sm"><?= $result["nama_produk"] ?></p>
                </div>
                <form action="" method="POST">
                    <button type="submit" name="submit" class="mt-4 sm:mt-0 bg-[#4a503d] text-[#d9d9c3] text-xs rounded-full px-4 py-1 hover:bg-[#3a3a2e] transition">
                        + Add To Wishlist
                    </button>
                </form>
            </div>

            <!-- Rating Box -->
            <div class="flex flex-col sm:flex-row sm:space-x-8 mb-6">
                <div class="flex flex-col items-center justify-center border border-[#3a3a2e] rounded-lg w-20 h-20 mb-4 sm:mb-0">
                    <span class="text-2xl font-semibold"><?= number_format($rataRating, 1) ?></span>
                    <div class="flex space-x-1 mt-1 text-[#e91e63]"> 
                      <?= str_repeat('<i class="fas fa-heart"></i>', round($rataRating)) ?>
                    </div>
                </div>
                <div class="flex flex-col justify-center border border-[#3a3a2e] rounded-lg px-4 py-2 text-xs sm:text-sm leading-tight">
                    <p class="flex items-center mb-1"><i class="fas fa-user mr-2"></i> <?= $jumlahReview ?> users</p>
                    <p class="flex items-center mb-1"><i class="fas fa-check-circle mr-2"></i> Reviewed this</p>
                    <p class="flex items-center"><i class="fas fa-user-check mr-2"></i> <?= $persenRekomendasi ?>% users</p>
                    <p class="flex items-center"><i class="fas fa-thumbs-up mr-2"></i> Recommended this</p>
                </div>
            </div>

            <hr class="border-[#3a3a2e] mb-4"/>
            <h3 class="font-semibold mb-2">Description</h3>
            <p class="text-xs sm:text-sm"><?= $result["deskripsi_produk"] ?></p>
        </div>
    </section>

    <!-- Review Section -->
    <section class="mt-10">
        <h3 class="font-semibold text-sm sm:text-base mb-4">MEMBER'S REVIEW</h3>

        <?php if (empty($review)): ?>
            <div class="text-center text-sm text-[#4a4f2a] py-10">
                <i class="fas fa-comment-dots text-3xl mb-3 text-[#4a4f2a]/50"></i>
                <p class="font-semibold">Belum ada review untuk produk ini.</p>
                <p class="text-xs text-[#4a4f2a]/70">Jadilah yang pertama memberikan review dan bantu pengguna lain!</p>
            </div>
        <?php else: foreach ($review as $row): ?>
            <article class="flex flex-col sm:flex-row sm:space-x-4 border border-[#3a3a2e] rounded-lg p-4 mb-6">
                <div class="flex-shrink-0 text-center sm:text-left mb-2 sm:mb-0">
                    <img src="<?= !empty($row['foto']) ? '../../admin/foto/' . $row['foto'] : '../../admin/foto/default-user.png' ?>" class="rounded-full w-16 h-16 object-cover mb-2"/>
                    <p class="text-xs font-semibold"><?= $row["username"] ?></p>
                    <p class="text-xs"><?= $row["jenis_kulit"] ?></p>
                </div>
                <div class="flex-1 text-xs sm:text-sm">
                    <div class="text-[#e74c3c] mb-2"><?= str_repeat('❤️', $row['rating']) ?></div>
                    <p><b><?= $row["username"] ?></b> recommends this product!<br><?= $row["komentar"] ?></p>
                </div>
            </article>
        <?php endforeach; endif; ?>
    </section>

    <!-- Form Review -->
    <div class="mt-8">
        <h3 class="font-semibold text-sm mb-2">Tulis Review Kamu</h3>
        <?php if (!$idUser): ?>
            <p class="text-sm text-red-600 mb-4">Silakan login terlebih dahulu untuk memberikan review.</p>
        <?php else: ?>
            <form method="POST">
                <label class="block text-sm mb-1">Rating:</label>
                <select name="rating" class="mb-4 w-24 border rounded px-2 py-1">
                    <?php for ($i = 1; $i <= 5; $i++) {
                        echo "<option value=\"$i\">$i " . str_repeat("❤️", $i) . "</option>";
                    } ?>
                </select>
                <label class="block text-sm mb-1">Komentar:</label>
                <textarea name="komentar" rows="3" class="w-full border rounded px-3 py-2 mb-4" placeholder="Tulis pengalamanmu..."></textarea>
                <button type="submit" name="submit_review" class="bg-[#4a503d] text-[#d9d9c3] px-6 py-2 rounded-full hover:bg-[#3a3a2e]">Kirim Review</button>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php require('../../../components/footer.php'); ?>
