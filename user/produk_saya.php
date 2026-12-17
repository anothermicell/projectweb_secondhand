<?php
$judul = "Produk Saya";
require 'header.php';
require_once '../config.php';
$db = new Database();

$id=(int)$_SESSION['id'];
$daftar=$db->sql("SELECT produk.*, kategori.nama_kategori FROM produk
                JOIN kategori ON produk.kategori_id = kategori.id
                WHERE produk.user_id = $id
                ORDER BY produk.id DESC");

$warna =[
    'pending' => 'bg-yellow-100 text-yellow-700',
    'approved' => 'bg-green-100 text-green-700',
    'rejected' => 'bg-red-100 text-red-700'
];
?>
<h1 class="text-2xl font-bold mb-4">Produk Saya</h1>
<?php if (count($daftar)==0){ ?>
    <p class="text-gray-500">
        Kamu belum punya produk!
        <a href="jual.php" class="text-blue-600 underline">Jual Sesuatu</a>
    </p>
<?php } else { ?>
    <div class="overflow-x-auto rounded border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left font-medium text-gray-900">
                <tr>
                    <th class="px-4 py-2">Foto</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Ukuran</th>
                    <th class="px-4 py-2">Kondisi</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 text-gray-700">
                <?php foreach($daftar as $p){ ?>
                    <tr>
                        <td class="px-4 py-2">
                            <?php if($p['gambar']){ ?>
                                <img src="../assets/img2/<?= htmlspecialchars($p['gambar']) ?>" alt="" class="size-12 rounded object-cover" />
                            <?php } else {echo "-"; } ?>
                        </td>
                        <td class="px-4 py-2 font-medium text-gray-900"><?= htmlspecialchars($p['nama_produk']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($p['nama_kategori']) ?></td>
                        <td class="px-4 py-2">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($p['ukuran']) ?? '' ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($p['kondisi']) ?? '' ?></td>
                        <td class="px-4 py-2">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium <?= $warna[$p['status']] ?? 'bg-gray-100 text-gray-700' ?>">
                                <?= htmlspecialchars($p['status']) ?>
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <a href="hapus.php?id=<?= $p['id'] ?>"
                            onclick="return confirm('Hapus produk ini?')"
                            class="text-red-600 underline">Hapus
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>
<?php require 'footer.php'; ?>