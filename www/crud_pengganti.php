<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
require_once('koneksi.php');
if($_POST['status']=="simpan"){
    $tanggal = $_POST["tanggal"];
    $nopol = $_POST["nopol"];
    $banyak = $_POST["banyak"];
    $nama = $_POST["nama"];        
    $nominal = preg_replace("/[^0-9]/", "", $_POST['nominal']);

    $sqlid ="SELECT id_saldo FROM tbl_saldo WHERE ket=0";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);

    $sql ="SELECT MAX(kode) AS kd FROM tbl_pengeluaran WHERE id_pengganti=1";
    $ret = $db->query($sql);
    $row = $ret->fetchArray(SQLITE3_ASSOC);
    $urutan = (int) substr($row['kd'], 0, 6);
    $urutan++;
    $kd = sprintf("%06s", $urutan);

    if($nopol==""){
        $sql = "INSERT INTO tbl_pengeluaran(id_saldo, kode, id_perbaikan, id_pengganti, id_suratjalan, tanggal, nopol, jumlah, nama, biayatunai, biayasangu, ket, edit)
        VALUES('$ids[id_saldo]', '$kd', '0', '1', '0', '$tanggal', '', '$banyak', '$nama', '$nominal', '0', '0', '0')";
        $cek = $db->exec($sql);
    }else{
        $sql = "INSERT INTO tbl_pengeluaran(id_saldo, kode, id_perbaikan, id_pengganti, id_suratjalan, tanggal, nopol, jumlah, nama, biayatunai, biayasangu, ket, edit)
        VALUES('$ids[id_saldo]', '$kd', '0', '1', '0', '$tanggal', '$nopol', '$banyak', '$nama', '$nominal', '0', '0', '0')";
        $cek = $db->exec($sql);
        $last_id = $db->lastInsertRowID();

        $sql ="SELECT MAX(kode) AS kd FROM tbl_perbaikan";
        $ret = $db->query($sql);                  
        $row = $ret->fetchArray(SQLITE3_ASSOC);
        $urutan = (int) substr($row['kd'], 0, 6);
        $urutan++;
        $kd = sprintf("%06s", $urutan);   

        $sql = "INSERT INTO tbl_perbaikan(id_pengganti, kode, tanggal, nopol, nama, nominal)VALUES('$last_id', '$kd', '$tanggal', '$nopol', '$nama', '$nominal')";
        $cek = $db->exec($sql);
    }

    $sql ="SELECT SUM(biayatunai) AS bya FROM tbl_pengeluaran WHERE ket=0";
    $ret = $db->query($sql);                  
    $keluar = $ret->fetchArray(SQLITE3_ASSOC);

    $klr = "UPDATE tbl_saldo SET pengeluarantunai='$keluar[bya]' WHERE ket='0'";
    $upt = $db->exec($klr);    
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
	$banyak = $_POST["banyak"];
    $nama = $_POST["nama"];    
    $nominal = preg_replace("/[^0-9]/", "", $_POST['nominal']);

    if($nopol==""){

        $sql = "UPDATE tbl_pengeluaran SET tanggal='$tanggal', nopol='', jumlah='$banyak', nama='$nama', biayatunai='$nominal', edit='$steah' WHERE id_pengeluaran='$id'";
        $cek = $db->exec($sql);

        $sql ="SELECT id_perbaikan FROM tbl_perbaikan WHERE id_pengganti='$id'";
        $ret = $db->query($sql);                  
        $row = $ret->fetchArray(SQLITE3_ASSOC);
        if($row['id_perbaikan']!=""){
            $sql = "DELETE FROM tbl_perbaikan WHERE id_pengganti='$id'";    
            $cek = $db->exec($sql);
        }       
    }else{
        $sql = "UPDATE tbl_pengeluaran SET tanggal='$tanggal', nopol='$nopol', jumlah='$banyak', nama='$nama', biayatunai='$nominal', edit='$steah' WHERE id_pengeluaran='$id'";
        $cek = $db->exec($sql);

        $sql ="SELECT id_perbaikan FROM tbl_perbaikan WHERE id_pengganti='$id'";
        $ret = $db->query($sql);                  
        $row = $ret->fetchArray(SQLITE3_ASSOC);
        if($row['id_perbaikan']==""){
            $sql ="SELECT MAX(kode) AS kd FROM tbl_perbaikan";
            $ret = $db->query($sql);                  
            $row = $ret->fetchArray(SQLITE3_ASSOC);
            $urutan = (int) substr($row['kd'], 0, 6);
            $urutan++;
            $kd = sprintf("%06s", $urutan);   
    
            $sql = "INSERT INTO tbl_perbaikan(id_pengganti, kode, tanggal, nopol, nama, nominal)VALUES('$id', '$kd', '$tanggal', '$nopol', '$nama', '$nominal')";
            $cek = $db->exec($sql);
        }else{
            $sql = "UPDATE tbl_perbaikan SET tanggal='$tanggal', nopol='$nopol', nama='$nama', nominal='$nominal', edit='$steah' WHERE id_pengganti='$id'";
            $cek = $db->exec($sql);
        }
    }    

    $sql ="SELECT SUM(biayatunai) AS bya FROM tbl_pengeluaran WHERE ket=0";
    $ret = $db->query($sql);                  
    $keluar = $ret->fetchArray(SQLITE3_ASSOC);

    $sqlid ="SELECT ket FROM tbl_saldo WHERE id_saldo='$_POST[ids]'";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);
    
    if($ids['ket']==0){
        $upt = "UPDATE tbl_saldo SET pengeluarantunai='$keluar[bya]' WHERE ket='0'";
        $upt = $db->exec($upt);
    }    
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else{

    $id = $_POST["id"];

    $sql = "DELETE FROM tbl_pengeluaran WHERE id_pengeluaran='$id'";    
    $cek = $db->exec($sql);

    $sql ="SELECT id_perbaikan FROM tbl_perbaikan WHERE id_pengganti='$id'";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);
    if($row['id_perbaikan']!=""){
        $sql = "DELETE FROM tbl_perbaikan WHERE id_pengganti='$id'";    
        $cek = $db->exec($sql);
    }

    $sql ="SELECT SUM(biayatunai) AS bya FROM tbl_pengeluaran WHERE ket=0";
    $ret = $db->query($sql);                  
    $keluar = $ret->fetchArray(SQLITE3_ASSOC);

    $sqlid ="SELECT ket FROM tbl_saldo WHERE id_saldo='$_POST[ids]'";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);
    
    if($ids['ket']==0){
        $upt = "UPDATE tbl_saldo SET pengeluarantunai='$keluar[bya]' WHERE ket='0'";
        $upt = $db->exec($upt);
    }    
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Hapus";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Hapus";
    }
}

?>