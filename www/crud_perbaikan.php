<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
require_once('koneksi.php');
if($_POST['status']=="simpan"){
    $tanggal = $_POST["tanggal"];
    $nopol = $_POST["nopol"];
    $nama = $_POST["nama"];        
    $nominal = preg_replace("/[^0-9]/", "", $_POST['nominal']);

        $sql ="SELECT MAX(kode) AS kd FROM tbl_perbaikan";
        $ret = $db->query($sql);                  
        $row = $ret->fetchArray(SQLITE3_ASSOC);
        $urutan = (int) substr($row['kd'], 0, 6);
        $urutan++;
        $kd = sprintf("%06s", $urutan);   

    $sql = "INSERT INTO tbl_perbaikan(id_pengganti, kode, tanggal, nopol, nama, nominal)VALUES('0', '$kd', '$tanggal', '$nopol', '$nama', '$nominal')";
    $cek = $db->exec($sql);
     
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Input";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Input";
    }
}else if($_POST['status']=="update"){

    $steah = date("d-m-Y");
    $id = $_POST["id"];
    $tanggal = $_POST["tanggal"];
	$nopol = $_POST["nopol"];
    $nama = $_POST["nama"];    
    $nominal = preg_replace("/[^0-9]/", "", $_POST['nominal']);

    $sql = "UPDATE tbl_perbaikan SET tanggal='$tanggal', nopol='$nopol', nama='$nama', nominal='$nominal', edit='$steah' WHERE id_perbaikan='$id'";
    $cek = $db->exec($sql);
 
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else{

    $id = $_POST["id"];

    $sql = "DELETE FROM tbl_perbaikan WHERE id_perbaikan='$id'";    
    $cek = $db->exec($sql);

    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Hapus";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Hapus";
    }
}

?>