<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../index.php");
    exit;
}
?>
<!doctype html>
<html>
  <head>
    <title>SecondHand || <?= htmlspecialchars($judul) ?></title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body class="group flex h-screen flex-col">
    <header class="relative z-50 flex items-center justify-between gap-4 border-b border-gray-200 bg-white px-6 py-3">
  <div class="flex items-center gap-4">
    <button
      type="button"
      id="sidebar-toggle"
      aria-expanded="false"
      aria-controls="app-sidebar"
      class="rounded-md p-2 text-gray-600 transition-colors hover:bg-gray-100 focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2 lg:hidden">
      <span class="sr-only">Toggle menu</span>

      <svg
        aria-hidden="true"
        xmlns="http://www.w3.org/2000/svg"
        class="size-5"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
        stroke-width="2"
      >
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>

    <span
      class="grid h-12 w-32 place-content-center rounded-lg bg-gray-100 text-sm text-gray-600"
      >SecondHand</span
    >
  </div>

  <div class="flex items-center gap-3 text-sm">
    <span class="text-gray-700"><?= htmlspecialchars($_SESSION['username']) ?></span>
    <a href="../logout.php" class="text-blue-600 underline">Logout</a>
  </div>
</header>

<div class="relative flex flex-1 overflow-hidden">
  <div
    data-sidebar-overlay
    aria-hidden="true"
    class="absolute inset-0 z-30 hidden bg-gray-900/50 max-lg:group-data-[sidebar=open]:block"></div>

  <div
    id="app-sidebar"
    class="absolute inset-y-0 start-0 z-40 w-64 -translate-x-full overflow-y-auto border-e border-gray-200 bg-white p-4 transition-[transform,visibility] duration-300 group-data-[sidebar=open]:translate-x-0 max-lg:invisible max-lg:group-data-[sidebar=open]:visible lg:static lg:shrink-0 lg:translate-x-0 max-lg:rtl:translate-x-full max-lg:rtl:group-data-[sidebar=open]:translate-x-0">
    <?php
    $aktif = basename($_SERVER['PHP_SELF']);
    $kelas_aktif = "block rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-900";
    $kelas_biasa = "block rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900";
    ?>
    <nav aria-label="Main">
        <ul class="space-y-1">
            <li><a href="index.php" class="<?= $aktif == 'index.php' ? $kelas_aktif : $kelas_biasa ?>">Beranda</a></li>
            <li><a href="jual.php" class="<?= $aktif == 'jual.php' ? $kelas_aktif : $kelas_biasa ?>">Jual Produk</a></li>
            <li><a href="produk_saya.php" class="<?= $aktif == 'produk_saya.php' ? $kelas_aktif : $kelas_biasa ?>">Postingan Saya</a></li>
            <li><a href="pesanan_saya.php" class="<?= $aktif == 'pesanan_saya.php' ? $kelas_aktif : $kelas_biasa ?>">Pesanan Saya</a></li>
        </ul>
    </nav>
  </div>

<div class="flex flex-1 flex-col overflow-y-auto">
    <main class="flex-1 p-6">