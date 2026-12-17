<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../index.php");
    exit;
}
require_once '../config.php';
$db = new Database();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$uid = (int)$_SESSION['id'];

if($id > 0){
    $d = $db->get("produk", ['id'=>$id, 'user_id'=>$uid]);
    if($d){
        if($d['gambar'] != "" && file_exists("../assets/img2/". $d['gambar'])){
            unlink("../assets/img2/". $d['gambar']);
        }
        $db->del("produk", ['id'=>$id, 'user_id'=>$uid]);
    }
}
echo "<script>window.location.assign('produk_saya.php');</script>";