<?php
session_start();
require_once('koneksi.php');
    $sql ="SELECT * FROM tbl_user WHERE user='$_POST[userlama]' AND pass='$_POST[passlama]'";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);
    if($row['nama']==""){
        echo"Username Atau Password Ada Yang Salah";
    }else{
        echo"sukses";
        $sql = "UPDATE tbl_user SET user='$_POST[userbaru]', pass='$_POST[passbaru]'";
        $cek = $db->exec($sql);
    }
?>