<?php
session_start();
require_once('koneksi.php');
if($_POST['status']=="simpan"){
  
    $nama = $_POST["nama"];  

    $sql = "INSERT INTO tbl_kotarute(namakota)VALUES('$nama')";
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Input";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Input";
    }
}else if($_POST['status']=="edit"){
  
    $id = $_POST["id"];
    $nama = $_POST["nama"];

    $sql = "UPDATE tbl_kotarute SET namakota='$nama' WHERE idkota='$id'";
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else{

    $id = $_POST["id"];

    $sql = "DELETE FROM tbl_kotarute WHERE idkota='$id'";    
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Hapus";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Hapus";
    }
}

?>