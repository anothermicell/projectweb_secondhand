<?php
$judul = "Beranda";
require 'header.php';
require_once '../config.php';
$db = new Database();
// beli produk
if(isset($_POST['beli'])){
    $produk_id = (int)$_POST['produk_id'];
    $pembeli_id = $_SESSION['id'];

    $p=$db->get("produk", ['id'=>$produk_id, 'status'=>'approved']);
    if(!$p){
        echo "<script>alert('Produk tidak ada'); location='index.php';</script>";
    } elseif ($p['user_id'] == $pembeli_id){
        echo "<script>alert('Produk kamu sendiri'); location='index.php';</script>";
    } else {
        // nyatet pesanan
        $db->insert("pesanan", ['produk_id'=>$produk_id, 'pembeli_id'=>$pembeli_id]);
        // ubah status produk
        $db->save("produk", ['status'=>'terjual'], ['id'=>$produk_id]);
        echo "<script>alert('Pesanan berhasil'); location='pesanan_saya.php');</script>";
    }
}
$kat = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$sql = "SELECT produk.*, kategori.nama_kategori FROM produk JOIN kategori ON produk.kategori_id = kategori.id WHERE produk.status = 'approved'";
if($kat > 0){
    $sql .= " AND produk.kategori_id = $kat";
}
$sql .= " ORDER BY produk.id DESC";

$daftar =$db->sql($sql);
$daftar_kategori = $db->show("kategori");
$nama_kat ="Semua";
foreach($daftar_kategori as $k){
    if($k['id'] == $kat){$nama_kat = $k['nama_kategori']; }
}
?>
<h1 class="text-2xl font-bold">Halo, <?= htmlspecialchars($_SESSION['username']) ?></h1>
<p class="mb-4 text-gray-500">Cari barang second pilihanmu</p>

<!-- filter -->
<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
  <?php foreach ($daftar as $p) { ?>
    <div class="overflow-hidden border border-gray-100 bg-white">
      <!-- card produk -->
      <div class="relative">
        <?php if ($p['gambar']) { ?>
          <img
            src="../assets/img2/<?= htmlspecialchars($p['gambar']) ?>"
            alt="<?= htmlspecialchars($p['nama_produk']) ?>"
            class="h-64 w-full object-cover"
          />
        <?php } else { ?>
          <div class="grid h-64 w-full place-content-center bg-gray-100 text-sm text-gray-400">
            Tanpa foto
          </div>
        <?php } ?>

        <button
          type="button"
          aria-label="Wishlist <?= htmlspecialchars($p['nama_produk']) ?>"
          class="absolute top-3 right-3 flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 shadow-sm transition hover:text-red-500"
        >
          <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
          </svg>
        </button>
      </div>

      <!-- Konten Produk -->
      <div class="p-6">
        <span class="inline-block bg-yellow-400 px-3 py-1.5 text-xs font-medium text-gray-900">
          <?= htmlspecialchars($p['kondisi'] ?: '-') ?>
        </span>

        <h3 class="mt-4 text-lg font-medium text-gray-900">
          <?= htmlspecialchars($p['nama_produk']) ?>
        </h3>

        <p class="mt-1.5 text-sm text-gray-700">
          Rp<?= number_format((float) $p['harga'], 0, ',', '.') ?>
        </p>

        <p class="mt-1.5 text-sm text-gray-500">Ukuran: <?= htmlspecialchars($p['ukuran'] ?: '-') ?></p>
        <form action="" method="post">
            <input type="hidden" name="produk_id" value="<?= $p['id'] ?>" />
            <button type="submit" name="beli"
                class="mt-4 block w-full rounded-sm bg-yellow-400 px-4 py-3 text-sm font-medium text-gray-900 hover:bg-yellow-500">
                Beli
            </button>
        </form>
      </div>
    </div>
  <?php } ?>
</div>

<?php if(count($daftar)==0){ ?>
  <p class="text-gray-500">Belum ada produk.</p>
<?php } else { ?>
  <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
    <?php foreach($daftar as $p){ ?>
      <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <?php if($p['gambar']){ ?>
          <img src="../assets/img2/<?= htmlspecialchars($p['gambar']) ?>" alt="" class="h-48 w-full object-cover" />
        <?php } else { ?>
          <div class="grid h-48 place-content-center bg-gray-100 text-sm text-gray-400">Tanpa foto</div>
        <?php } ?>
        <div class="p-3">
          <h2 class="truncate font-medium text-gray-900"><?= htmlspecialchars($p['nama_produk']) ?></h2>
          <p class="mt-1 font-semibold text-blue-600">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
          <p class="mt-1 text-xs text-gray-500"><?= htmlspecialchars($p['ukuran']) ?> · <?= htmlspecialchars($p['kondisi']) ?></p>
        </div>
      </div>
    <?php } ?>
  </div>
<?php } ?>
<?php require 'footer.php'; ?>