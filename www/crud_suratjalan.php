<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
require_once('koneksi.php');
if($_POST['status']=="simpan"){
    $cg = strtoupper($_POST["cg"]);
    if($cg=='C'){
        $sql ="SELECT MAX(no_sj) AS sj FROM tbl_suratjalan WHERE status_armada='C'";
        $ret = $db->query($sql);                  
        $row = $ret->fetchArray(SQLITE3_ASSOC);
    }else{
        $sql ="SELECT MAX(no_sj) AS sj FROM tbl_suratjalan WHERE status_armada='G'";
        $ret = $db->query($sql);                  
        $row = $ret->fetchArray(SQLITE3_ASSOC);
    }
    $tanggal = date("Y-m-d");
    $kode = $_POST["kode"];
    $nama = $_POST["nama"];    
    $nopol = $_POST["nopol"];
    $supir = $_POST["supir"];
    $kernet = $_POST["kernet"];
    $tujuan = $_POST["tujuan"];
    $masa = $_POST["masa"];
    $nominal = preg_replace("/[^0-9]/", "", $_POST['nominal']);

    $urutan = (int) substr($row['sj'], 0, 6);
    $urutan++;
    $sj = sprintf("%06s", $urutan);

    $sql = "INSERT INTO tbl_suratjalan(no_sj, tanggal, kode_order, pengorder, status_armada, nopol, supir, kernet, rutetujuan, masa_berlaku, uang_berangkat)
    VALUES('$sj', '$tanggal', '$kode', '$nama', '$cg', '$nopol', '$supir', '$kernet', '$tujuan', '$masa', '$nominal')";
    $cek = $db->exec($sql);

    $last_id = $db->lastInsertRowID();
    $dirham = 0;

    $sql ="SELECT SUM(uang_berangkat) AS uang, SUM(uang_pulang) AS pesse FROM tbl_suratjalan WHERE id_sj=$last_id";
    $ret = $db->query($sql);                  
    $fulus = $ret->fetchArray(SQLITE3_ASSOC);
    $dirham = $fulus['uang'] + $fulus['pesse'];
    
    $sqlid ="SELECT id_saldo FROM tbl_saldo WHERE ket=0";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);

    $sql = "INSERT INTO tbl_pengeluaran(id_saldo, kode, id_perbaikan, id_pengganti, id_suratjalan, tanggal, nopol, jumlah, nama, biayatunai, biayasangu, ket, edit)
    VALUES('$ids[id_saldo]', '$sj', '0', '0', '$last_id', '$masa', '', '', 'Surat Jalan Nopol $nopol', '0', '$dirham', '0', '0')";
    $last = $db->exec($sql);

    $sql ="SELECT SUM(biayasangu) AS bya FROM tbl_pengeluaran WHERE ket=0";
    $ret = $db->query($sql);                  
    $keluar = $ret->fetchArray(SQLITE3_ASSOC);

    $klr = "UPDATE tbl_saldo SET pengeluaransangu='$keluar[bya]' WHERE ket='0'";
    $upt = $db->exec($klr);     
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Input";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Input";
    }
}else if($_POST['status']=="pulang"){

    $steah = date("d-m-Y");
    $id = $_POST["id"];
    $pulang = $_POST["pulang"];
    $jenis = $_POST["jenis"];
    $isi = $_POST["isi"];
    $shipment = $_POST["shipment"];
    $berat = preg_replace("/[^0-9]/", "", $_POST['berat']);
    $kirim = $_POST["kirim"];
    $rute = $_POST["rute"]; 
    $nominal = preg_replace("/[^0-9]/", "", $_POST['uang']);
    $ongkos = preg_replace("/[^0-9]/", "", $_POST['ongkos']);

    $sql = "UPDATE tbl_suratjalan SET tgl_pulang='$pulang', jenismuatan='$jenis', isimuatan='$isi', shipment='$shipment', berat='$berat', tgl_kirim='$kirim', rutepulang='$rute', uang_pulang='$nominal', ongkos='$ongkos', edit='$steah' WHERE id_sj='$id'";
    $cek = $db->exec($sql);

    $sqlid ="SELECT ket FROM tbl_saldo WHERE id_saldo='$_POST[ids]'";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);
    
    if($ids['ket']==0){
        $sql ="SELECT SUM(uang_berangkat) AS uang, SUM(uang_pulang) AS pesse FROM tbl_suratjalan WHERE id_sj=$id";
        $ret = $db->query($sql);                  
        $fulus = $ret->fetchArray(SQLITE3_ASSOC);
        $dirham = $fulus['uang'] + $fulus['pesse'];    
    
        $sqlkel ="UPDATE tbl_pengeluaran SET biayasangu='$dirham' WHERE id_suratjalan='$id'";
        $retkel = $db->exec($sqlkel);    
        
        $sql ="SELECT SUM(biayasangu) AS bya FROM tbl_pengeluaran WHERE ket=0";
        $ret = $db->query($sql);                  
        $keluar = $ret->fetchArray(SQLITE3_ASSOC);
    
        $klr = "UPDATE tbl_saldo SET pengeluaransangu='$keluar[bya]' WHERE ket='0'";
        $upt = $db->exec($klr);  
    }  
  
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else if($_POST['status']=="tt"){

    $spnopol = $_POST["spnopol"];

    $sql ="SELECT MAX(kode) AS kodex FROM tbl_tandaterima";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);

    $urutan = (int) substr($row['kodex'], 0, 6);
    $urutan++;
    $kd = sprintf("%06s", $urutan);

    $sql = "INSERT INTO tbl_tandaterima(id_sj, kode)VALUES('$spnopol', '$kd')";
    $cek = $db->exec($sql);
  
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else if($_POST['status']=="update"){

    $id = $_POST["id"];
    $kode = $_POST["kode"];
    $nama = $_POST["nama"];
    $cg = $_POST["cg"];
    $nopol = $_POST["nopol"];
    $supir = $_POST["supir"];
    $kernet = $_POST["kernet"];
    $tujuan = $_POST["tujuan"];
    $masa = $_POST["masa"];
    $nominal = preg_replace("/[^0-9]/", "", $_POST['nominal']);

    $sql = "UPDATE tbl_suratjalan SET kode_order='$kode', pengorder='$nama', status_armada='$cg', nopol='$nopol', supir='$supir', kernet='$kernet', rutetujuan='$tujuan', masa_berlaku='$masa', uang_berangkat='$nominal' WHERE id_sj='$id'";
    $cek = $db->exec($sql);

    $sqlid ="SELECT ket FROM tbl_saldo WHERE id_saldo='$_POST[ids]'";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);
    
    if($ids['ket']==0){
        $sql ="SELECT SUM(uang_berangkat) AS uang, SUM(uang_pulang) AS pesse FROM tbl_suratjalan WHERE id_sj=$id";
        $ret = $db->query($sql);                  
        $fulus = $ret->fetchArray(SQLITE3_ASSOC);
        $dirham = $fulus['uang'] + $fulus['pesse'];    
    
        $sqlkel ="UPDATE tbl_pengeluaran SET tanggal='$masa', nama='Surat Jalan Nopol $nopol', biayasangu='$dirham' WHERE id_suratjalan='$id'";
        $retkel = $db->exec($sqlkel);    
        
        $sql ="SELECT SUM(biayasangu) AS bya FROM tbl_pengeluaran WHERE ket=0";
        $ret = $db->query($sql);                  
        $keluar = $ret->fetchArray(SQLITE3_ASSOC);
    
        $klr = "UPDATE tbl_saldo SET pengeluaransangu='$keluar[bya]' WHERE ket='0'";
        $upt = $db->exec($klr);  
    }      
    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Perbarui";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Perbarui";
    }
}else{

    $id = $_POST["id"];

    $sql = "DELETE FROM tbl_suratjalan WHERE id_sj='$id'";    
    $cek = $db->exec($sql);

    $sql1 = "DELETE FROM tbl_tagihan WHERE idsj='$id'";    
    $cek1 = $db->exec($sql1);

    $sql2 = "DELETE FROM tbl_pengeluaran WHERE id_suratjalan='$id'";    
    $cek2 = $db->exec($sql2);

    $sqlid ="SELECT ket FROM tbl_saldo WHERE id_saldo='$_POST[ids]'";
    $retid = $db->query($sqlid);                  
    $ids = $retid->fetchArray(SQLITE3_ASSOC);
    
    if($ids['ket']==0){
        $sql ="SELECT SUM(biayasangu) AS bya FROM tbl_pengeluaran WHERE ket=0";
        $ret = $db->query($sql);                  
        $keluar = $ret->fetchArray(SQLITE3_ASSOC);
    
        $klr = "UPDATE tbl_saldo SET pengeluaransangu='$keluar[bya]' WHERE ket='0'";
        $upt = $db->exec($klr); 
    }

    if(!$cek){
        $_SESSION['notif'] = "Data Gagal di Hapus";
    }else{
        $_SESSION['notif'] = "Data Berhasil di Hapus";
    }
}

?>