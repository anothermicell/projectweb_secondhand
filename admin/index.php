<?php
$judul="Kelola User & Moderator";
require 'header.php';
require_once '../config.php';
$db= new Database();

// Mengelola user
if(isset($_POST['simpan'])){
    $id=(int)$_POST['id'];
    $role=$_POST['role'];

    //cuma ada 3 role
    if($role=='user' || $role=='moderator' || $role=='admin'){
        $db->save("users", ['role'=>$role], ['id'=>$id]);
        echo"<script>alert('Role berhasil diubah'); location='index.php';</script>";
    }
}
// menghapus user
if(isset($_POST['hapus'])){
    $id=(int)$_POST['id'];

    if($id != $_SESSION['id']){
        $db->del("users", ['id' => $id]);
        echo "<script>alert('User telah dihapus'); location='index.php';</script>";
    }
}

// mengambil semua user didatabase
$daftar=$db->show("users");
?>
<h1 class="text-2xl font-bold mb-4">Kelola User & Moderator</h1>
<!-- Tabel -->
<table class="min-w-full divide-y divide-gray-200 border border-gray-200 text-sm">
    <thead class="bg-gray-50 text-left">
        <tr>
            <th class="px-4 py-2">Nama</th>
            <th class="px-4 py-2">Username</th>
            <th class="px-4 py-2">Role</th>
        </tr>
    </thead>

    <tbody class="divide-y divide-gray-200">
        <?php foreach($daftar as $u){ ?>
            <tr>
                <td class="px-4 py-2"><?= htmlspecialchars($u['nama_lengkap']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($u['username']) ?></td>
                <td class="px-4 py-2">
                    <?php if($u['id'] ==  $_SESSION['id']){ ?>
                        <!-- akun admin -->
                        <?= $u['role'] ?>
                   <?php } else { ?>
                    <!-- akun selain admin -->
                     <form action="" method="post" class="flex gap-2">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>" />

                        <select name="role" class="rounded border border-gray-300 px-2 py-1">
                            <option value="user" <?= $u['role']=='user' ? 'selected' : '' ?>>user</option>
                            <option value="moderator" <?= $u['role']=='moderator' ? 'selected' : '' ?>>moderator</option>
                            <option value="admin" <?= $u['role']=='admin' ? 'selected' : '' ?>>admin</option>
                        </select>
                        <button type="submit" name="simpan"
                            class="rounded bg-blue-600 px-3 py-1 text-white hover:bg-blue-700">
                            Simpan
                        </button>
                     </form>
                <?php } ?>
                </td>
                <td class="px-4 py-2">
                    <?php if($u['id'] != $_SESSION['id']){ ?>
                        <form action="" method="post" onsubmit="return confirm('Anda ingin menghapus user ini?');">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>" />
                            <button type="submit" name="hapus"
                                class="rounded bg-red-600 px-3 py-1 text-white hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php require 'footer.php'; ?>