<?php
$judul="Periksa Produk";
require 'header.php';
require_once '../config.php';
$db = new Database();

if(isset($_POST['id'], $_POST['aksi'])){
    $id=(int)$_POST['id'];
    $aksi=$_POST['aksi'];
    if(in_array($aksi, ['approved', 'rejected'])){
        $db->save("produk", ['status'=>$aksi], ['id'=>$id]);
        echo "<script>alert('Status produk diperbarui'); location='index.php';</script>";
    }
}

$daftar = $db->sql("SELECT produk.*, kategori.nama_kategori, users.username AS penjual
                    FROM produk
                    JOIN kategori ON produk.kategori_id = kategori.id
                    JOIN users ON produk.user_id = users.id
                    WHERE produk.status = 'pending'
                    ORDER BY produk.id ASC");
?>
<h1 class="text-2xl font-bold mb-4">Periksa produk</h1>
<?php if(count($daftar)==0){ ?>
    <p class="text-gray-500">Tidak ada produk yang diperiksa.</p>
<?php } else { ?>
    <div class="overflow-x-auto rounded border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left fount-medium text-gray-900">
                <tr>
                    <th class="px-4 py-2">Foto</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Penjual</th>
                    <th class="px-4 py-2">Deskripsi</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 text-gray-700">
                <?php foreach($daftar as $p){ ?>
                    <tr>
                        <td class="px-4 py-2">
                            <?php if($p['gambar']){ ?>
                                <img src="../assets/img2/<?= htmlspecialchars($p['gambar']) ?>" alt="" class="size-12 rounded object-cover" />
                            <?php } else { echo "-"; } ?>
                        </td>
                        <td class="px-4 py-2 font-medium text-gray-900"><?= htmlspecialchars($p['nama_produk']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($p['nama_kategori']) ?></td>
                        <td class="px-4 py-2">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($p['penjual']) ?></td>
                        <td class="max-w-xs px-4 py-2"><?= htmlspecialchars($p['deskripsi']) ?></td>
                        <td class="px-4 py-2">
                            <form action="" method="post" class="flex gap-2">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>" />
                                <button type="submit" name="aksi" value="approved"
                                    class="rounded bg-green-600 px-3 py-1 text-xs font-medium text-white hover:bg-green-700">
                                    Setujui
                                </button>
                                <button type="submit" name="aksi" value="rejected"
                                    class="rounded bg-red-600 px-3 py-1 text-xs font-medium text-white hover:bg-red-700">
                                    Tolak
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>
<?php require 'footer.php'; ?>