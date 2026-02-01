<?php
session_start();
require_once('koneksi.php');
if($_POST['status']=="simpan"){
  
    $mitra = $_POST["mitra"];
    $rute = $_POST["rute"];
    $ton = $_POST["ton"];
    $nilai = $_POST["nilai"];

    $sql = "INSERT INTO tbl_ongkos(id_mitra, id_rute, tonase, nilai)VALUES('$mitra', '$rute', '$ton', '$nilai')";
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Input";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Input";
    }
}else if($_POST['status']=="update"){
  
    $id = $_POST["id"];
    $mitra = $_POST["mitra"];
    $rute = $_POST["rute"];
    $ton = $_POST["ton"];
    $nilai = $_POST["nilai"];

    $sql = "UPDATE tbl_ongkos SET id_mitra='$mitra', id_rute='$rute', tonase='$ton', nilai='$nilai' WHERE id_ongkos='$id'";
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else{

    $id = $_POST["id"];

    $sql = "DELETE FROM tbl_ongkos WHERE id_ongkos='$id'";    
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Hapus";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Hapus";
    }
}

?>