<?php
$judul="Pesanan Saya";
require 'header.php';
require_once '../config.php';
$db= new Database();

// ambil pesanan
$id=(int)$_SESSION['id'];
$daftar = $db->sql("SELECT produk.nama_produk, produk.harga, users.username AS penjual, users.no_hp
                    FROM pesanan
                    JOIN produk ON pesanan.produk_id = produk.id
                    JOIN users ON produk.user_id = users.id
                    WHERE pesanan.pembeli_id = $id
                    ORDER BY pesanan.id DESC");
?>
<h1 class="text-2xl font-bold mb-4">Pesanan Saya</h1>

<!-- tabel tampilan -->
<table class="min-w-full divide-y divide-gray-200 border border-gray-200 text-sm">
    <tr class="bg-gray-50 text-left">
        <th class="px-4 py-2">Produk</th>
        <th class="px-4 py-2">Harga</th>
        <th class="px-4 py-2">Whatsapp</th>
    </tr>

    <?php foreach($daftar as $p){ ?>
        <tr class="border-t border-gray-200">
            <td class="px-4 py-2"><?= htmlspecialchars($p['nama_produk']) ?></td>
            <td class="px-4 py-2">Rp <?= number_format($p['harga'], 0, '-', '.') ?></td>
            <td class="px-4 py-2">
                <?php if ($p['no_hp']){ ?>
                    <a href="https://wa.me/62<?= substr($p['no_hp'], 1)?>" target="_blank" class="text-blue-600 underline">
                        <?= htmlspecialchars($p['no_hp']) ?>
                    </a>
               <?php } else { echo "Belum ada nomor"; } ?>
            </td>
        </tr>
    <?php } ?>
</table>

<?php if(count($daftar)==0){ ?>
    <p class="mt-4 text-gray-500">Kamu belum membeli produk</p>
<?php } ?>

<?php require 'footer.php'; ?>