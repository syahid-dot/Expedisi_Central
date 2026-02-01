<?php
session_start();
require_once('koneksi.php');
if($_POST['status']=="simpan"){

    $sqlid ="SELECT id_saldo FROM tbl_saldo WHERE ket=0";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);

    $sql ="SELECT MAX(kode) AS kd FROM tbl_kasmasuk";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);

    $urutan = (int) substr($row['kd'], 0, 6);
    $urutan++;
    $kd = sprintf("%06s", $urutan);
    
    $tanggal = $_POST["tanggal"];
    $nama = $_POST["nama"];     
    $jenis = $_POST["jenis"];
    $nominal = preg_replace("/[^0-9]/", "", $_POST['nominal']);

    if($jenis=="tunai"){

        $sql = "INSERT INTO tbl_kasmasuk(jeniskas, id_saldo, kode, tanggal, keterangan, tunai, sangu, statusx)
        VALUES('$jenis', '$ids[id_saldo]', '$kd', '$tanggal', '$nama', '$nominal', '0', '0')";
        $cek = $db->exec($sql);
    
        $sql ="SELECT SUM(tunai) AS tunai FROM tbl_kasmasuk WHERE statusx=0";
        $ret = $db->query($sql);                  
        $masuk = $ret->fetchArray(SQLITE3_ASSOC);

        $sql = "UPDATE tbl_saldo SET pemasukantunai='$masuk[tunai]' WHERE ket='0'";
        $upt = $db->exec($sql);
    }else{

        $sql = "INSERT INTO tbl_kasmasuk(jeniskas, id_saldo, kode, tanggal, keterangan, tunai, sangu, statusx)
        VALUES('$jenis', '$ids[id_saldo]', '$kd', '$tanggal', '$nama', '0', '$nominal', '0')";
        $cek = $db->exec($sql);
    
        $sql ="SELECT SUM(sangu) AS sangu FROM tbl_kasmasuk WHERE statusx=0";
        $ret = $db->query($sql);                  
        $masuk = $ret->fetchArray(SQLITE3_ASSOC);

        $sql = "UPDATE tbl_saldo SET pemasukansangu='$masuk[sangu]' WHERE ket='0'";
        $upt = $db->exec($sql);
    }

    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Input";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Input";
    }
}else if($_POST['status']=="update"){

    $steah = date("d-m-Y");
    $id = $_POST["id"];
	$tanggal = $_POST["tanggal"];
    $jenis = $_POST["jenis"];
    $nama = $_POST["nama"];
    $nominal = preg_replace("/[^0-9]/", "", $_POST['nominal']);

    if($jenis=="tunai"){

        $sql = "UPDATE tbl_kasmasuk SET jeniskas='$jenis', tanggal='$tanggal', keterangan='$nama', tunai='$nominal', sangu=0, edit='$steah' WHERE id_kasmasuk='$id'";
        $cek = $db->exec($sql);
    }else{
        $sql = "UPDATE tbl_kasmasuk SET jeniskas='$jenis', tanggal='$tanggal', keterangan='$nama', tunai=0, sangu='$nominal', edit='$steah' WHERE id_kasmasuk='$id'";
        $cek = $db->exec($sql);
    }
    
    $sql ="SELECT SUM(tunai) AS tunai, SUM(sangu) AS sangu FROM tbl_kasmasuk WHERE statusx=0";
    $ret = $db->query($sql);                  
    $masuk = $ret->fetchArray(SQLITE3_ASSOC);

    $sqlid ="SELECT ket FROM tbl_saldo WHERE id_saldo='$_POST[ids]'";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);
    
    if($ids['ket']==0){
        $upt = "UPDATE tbl_saldo SET pemasukantunai='$masuk[tunai]', pemasukansangu='$masuk[sangu]' WHERE ket='0'";
        $upt = $db->exec($upt);
    }    

    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else{

    $id = $_POST["id"];

    $sql = "DELETE FROM tbl_kasmasuk WHERE id_kasmasuk='$id'";    
    $cek = $db->exec($sql);

    $sql ="SELECT SUM(tunai) AS tunai, SUM(sangu) AS sangu FROM tbl_kasmasuk WHERE statusx=0";
    $ret = $db->query($sql);                  
    $masuk = $ret->fetchArray(SQLITE3_ASSOC);

    $sqlid ="SELECT ket FROM tbl_saldo WHERE id_saldo='$_POST[ids]'";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);
    
    if($ids['ket']==0){
        $upt = "UPDATE tbl_saldo SET pemasukantunai='$masuk[tunai]', pemasukansangu='$masuk[sangu]' WHERE ket='0'";
        $upt = $db->exec($upt);
    }
       
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Hapus";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Hapus";
    }
}

?>