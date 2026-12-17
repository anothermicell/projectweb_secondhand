<?php
$judul = "Jual Produk";
require 'header.php';
require_once '../config.php';
$db = new Database();

if(isset($_POST['cjual'])){ //menyimpan produk
    //ambil data dari form
    $nama=trim($_POST['nama_produk']);
    $kategori=$_POST['kategori_id'];
    $harga=$_POST['harga'];
    $ukuran=trim($_POST['ukuran']);
    $kondisi=$_POST['kondisi'];
    $deskripsi=trim($_POST['deskripsi']);
    // ambil foto dalam format jpg/jpeg
    $gambar=$_FILES['gambar'];
    $ekstensi=strtolower(pathinfo($gambar['name'], PATHINFO_EXTENSION));

    // cek data, kalo salah muncul peringatan
    if($nama=='' || $kategori=='' || $harga==''){
        echo "<script>alert('Nama, kategori, dan harga harus diisi!');</script>";
    } elseif(!is_numeric($harga) || $harga<=0){
        echo "<script>alert('Harga harus diatas 0!');</script>";
    } else {
        // nyimpen foto difolder assets/img2
        $namaFile=time(). '_'.$_SESSION['id'].'.'.$ekstensi;
        move_uploaded_file($gambar['tmp_name'], '../assets/img2/'.$namaFile);
        // nyimpen data produk ke table produk dlm database
        $ok = $db->insert("produk",[
            'user_id' => $_SESSION['id'],
            'kategori_id' => $kategori,
            'nama_produk' => $nama,
            'deskripsi' => $deskripsi,
            'harga' => $harga,
            'ukuran' => $ukuran,
            'gambar' => $namaFile,
            'kondisi' => $kondisi,
            'status' => 'pending'
        ]);
        if($ok==1){
            echo "<script>alert('Produk diposting!'); location='jual.php';</script>";
        } else {
            echo "<script>alert('Produk Ditolak!');</script>";
        }
    }
}
$daftar_kategori = $db->show("kategori"); //ambil semua kategori buat isi di form
?>

<h1 class="text-2xl font-bold mb-4">Jual Produk</h1>
<form action="" method="post" enctype="multipart/form-data">
    <div class="mx-w-xl space-y-4">
        <!-- produk -->
         <label for="NamaProduk" clas="block">
            <span class="text-sm font-medium text-gray-700"> Nama Produk </span>
            <input
            type="text"
            id="NamaProduk"
            name="nama_produk"
            Required
            class="mt-0.5 w-full rounded border border-gray-300 px-3 py-2 shadow-sm sm:text-sm"/>
         </label>
        <!-- end produk -->

        <!-- harga -->
        <label for="Harga" clas="block">
            <span class="text-sm font-medium text-gray-700"> Harga </span>
            <input
            type="number"
            id="Harga"
            name="harga"
            min="1"
            Required
            class="mt-0.5 w-full rounded border border-gray-300 px-3 py-2 shadow-sm sm:text-sm"/>
         </label>
         <!-- end harga -->

         <!-- ukuran -->
        <label for="Ukuran" clas="block">
            <span class="text-sm font-medium text-gray-700"> Ukuran </span>
            <select
            id="Ukuran"
            name="ukuran"
            class="mt-0.5 w-full rounded border border-gray-300 px-3 py-2 shadow-sm sm:text-sm">
            <option value="">Pilih Ukuran</option>
            <option value="S">S</option>
            <option value="M">M</option>
            <option value="L">L</option>
            <option value="Xl">XL</option>
            </select>
         </label>

         <!-- kategori -->
          <label for="Kategori">
            <span class="text-sm font-medium text-gray-700"> Kategori </span>
            <select
            id="Kategori"
            name="kategori_id"
            required
            class="mt-0.5 w-full rounded border border-gray-300 px-3 py-2 shadow-sm sm:text-sm">

            <option value="">Pilih Kategori</option>
            <?php foreach($daftar_kategori as $k){ ?>
                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
            <?php } ?>
            </select>
          </label>
          <!-- end kategori -->

          <!-- kondisi produk -->
           <fieldset>
            <legend class="text-sm font-medium fpnt-gray-700">Kondisi Produk</legend>
            <div class="mt-1 flex flex-wrap gap-4">
                <label for="Baru" class="flex items-center gap-2 text-sm text-gray-700">
                    <input
                    type="radio"
                    id="Baru"
                    name="kondisi"
                    value="New Product"
                    checked
                    /> Barang Baru
                </label>

                <label for="Bagus" class="flex items-center gap-2 text-sm text-gray-700">
                    <input
                    type="radio"
                    id="Bagus"
                    name="kondisi"
                    value="Pemakaian"
                    checked
                    /> Bekas Pemakaian
                </label>

                <label for="Layak" class="flex items-center gap-2 text-sm text-gray-700">
                    <input
                    type="radio"
                    id="Layak"
                    name="kondisi"
                    value="Old Product"
                    checked
                    /> Pemakaian Lama
                </label>
            </div>
           </fieldset>
           <!-- end kondisi -->

           <!-- deksripsi produk -->
            <label for="Deskripsi" class="block">
                <span class="text-sm font-medium text-gray-700">Deskripsi</span>
                <textarea
                id="Deskripsi"
                name="deskripsi"
                rows="4"
                placeholder="Barang baru, pemakaian seminggu"
                class="mt-0.5 w-full rounded border border-gray-300 px-3 py-2 shadow-sm sm:text-sm">
                </textarea>
            </label>
            <!-- end deskripsi -->

            <!-- upload foto -->
             <label for="Gambar" class="block cursor-pointer rounded border border-dashed border-gray-300 p-6 text-center text-gray-900 shadow-sm">
                <span class="font-medium">Foto Produk</span>
                <span id="NamaFile" class="mt-2 block text-xs text-gray-700"></span>

                <input
                type="file"
                id="Gambar"
                name="gambar"
                accept="image/*"
                required
                class="sr-only"
                onchange="document.getElementById('NamaFile').textContent=this.files[0].name"/>
             </label>

            <!-- simpan -->
             <button type="submit" name="cjual" class="rounded bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Simpan Produk
             </button>
            <!-- end simpan -->
    </div>
</form>