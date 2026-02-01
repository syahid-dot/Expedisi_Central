<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
session_start();
require_once('koneksi.php');
if($_POST['status']=="lanjut"){
    $sql ="SELECT MAX(kode) AS kd FROM tbl_saldo";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);

    $urutan = (int) substr($row['kd'], 0, 6);
    $urutan++;
    $kd = sprintf("%06s", $urutan);

    $tgl = $_POST['tanggal'];
    $sql = "INSERT INTO tbl_saldo(tanggal, kode, pemasukantunai, pemasukansangu, pengeluarantunai, pengeluaransangu, saldo, ket)
    VALUES('$tgl', '$kd', '', '', '', '', '0', '0')";
    $cek = $db->exec($sql);
}else{
    $sql ="SELECT id_saldo FROM tbl_saldo WHERE ket=0";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);

    if($row['id_saldo']!=""){
        $sql = "UPDATE tbl_kasmasuk SET statusx=1 WHERE id_saldo='$row[id_saldo]'";
        $upt = $db->exec($sql);

        $sql = "UPDATE tbl_pengeluaran SET ket=1 WHERE id_saldo='$row[id_saldo]'";
        $upt = $db->exec($sql);

        $sql = "UPDATE tbl_saldo SET ket=1 WHERE id_saldo='$row[id_saldo]'";
        $upt = $db->exec($sql);        
    }

    $sql ="SELECT pemasukantunai, pemasukansangu, pengeluarantunai, pengeluaransangu FROM tbl_saldo WHERE id_saldo='$row[id_saldo]'";
    $ret = $db->query($sql);                  
    $kas = $ret->fetchArray(SQLITE3_ASSOC);

    $saldo = $kas['pemasukantunai'] + $kas['pemasukansangu'] - $kas['pengeluarantunai'] - $kas['pengeluaransangu'];
    
    $sql = "UPDATE tbl_saldo SET saldo='$saldo' WHERE id_saldo='$row[id_saldo]'";
    $upt = $db->exec($sql); 
}

?>