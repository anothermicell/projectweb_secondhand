<?php
$judul = "Kelola Kategori";
require 'header.php';
require_once '../config.php';
$db = new Database();

// nambah kategori
if(isset($_POST['tambah'])){
    $nama = trim($_POST['nama_kategori']);

    if($nama == ''){
        echo "<script>alert('Nama kategori harus diisi!');</script>";
    } else {
        $db->insert("kategori", ['nama_kategori'=>$nama]);
        echo "<script>alert('Kategori ditambahkan!'); location='kategori.php';</script>";
    }
}

// hapus kategori
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    $dipakai = $db->countWhere("produk", ['kategori_id'=>$id]);

    if($dipakai > 0){
        echo "<script>alert('Kategori masih dipakai produk!'); location='kategori.php';</script>";
    } else {
        $db->del("kategori", ['id'=>$id]);
        echo "<script>alert('Kategori dihapus!'); location='kategori.php';</script>";
    }
}

// ngambil kategori dari database
$daftar = $db->show("kategori");
?>
<h1 class="text-2xl font-bold mb-4">Kelola Kategori</h1>
<!-- tambah kategori -->
<form action="" method="post" class="mb-6 flex max-w-md gap-2">
  <input type="text" name="nama_kategori" placeholder="Nama kategori baru" required
    class="w-full rounded border border-gray-300 px-3 py-2 text-sm" />
  <button type="submit" name="tambah"
    class="rounded bg-blue-600 px-4 py-2 text-sm text-white">
    Tambah
    </button>
</form>

<!-- Tabel kategori -->
<table class="w-full max-w-md border border-gray-200 text-sm">
  <tr class="bg-gray-50 text-left">
    <th class="px-4 py-2">Nama Kategori</th>
    <th class="px-4 py-2">Aksi</th>
  </tr>

  <?php foreach($daftar as $k){ ?>
    <tr class="border-t border-gray-200">
      <td class="px-4 py-2"><?= htmlspecialchars($k['nama_kategori']) ?></td>
      <td class="px-4 py-2">
        <a href="kategori.php?hapus=<?= $k['id'] ?>"
           onclick="return confirm('Hapus kategori ini?')"
           class="text-red-600 underline">
           Hapus
        </a>
      </td>
    </tr>
  <?php } ?>
</table>

<?php require 'footer.php'; ?>