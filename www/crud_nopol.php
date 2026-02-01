<?php
session_start();
require_once('koneksi.php');
if($_POST['status']=="simpan"){
  
    $nopol = $_POST["nopol"];  

    $sql = "INSERT INTO tbl_nopol(nopolx)VALUES('$nopol')";
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Input";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Input";
    }
}else if($_POST['status']=="edit"){
  
    $id = $_POST["id"];
    $nama = $_POST["nama"];

    $sql = "UPDATE tbl_nopol SET nopolx='$nama' WHERE idnopol='$id'";
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else{

    $id = $_POST["id"];

    $sql = "DELETE FROM tbl_nopol WHERE idnopol='$id'";    
    $cek = $db->exec($sql);
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Hapus";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Hapus";
    }
}

?>