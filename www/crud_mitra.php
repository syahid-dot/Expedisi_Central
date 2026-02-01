<?php
session_start();
require_once('koneksi.php');
if($_POST['status']=="simpan"){
  
    $nama = $_POST["nama"];
    $ket = $_POST["ton"];

    $sql = "INSERT INTO tbl_mitra(mitra, ket)VALUES('$nama', '$ket')";
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Input";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Input";
    }
}else if($_POST['status']=="edit"){
  
    $id = $_POST["id"];
    $nama = $_POST["nama"];
    $ton = $_POST["ton"];

    $sql = "UPDATE tbl_mitra SET mitra='$nama', ket='$ton' WHERE idmitra='$id'";
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else{

    $id = $_POST["id"];

    $sql = "DELETE FROM tbl_mitra WHERE idmitra='$id'";    
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Hapus";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Hapus";
    }
}

?>