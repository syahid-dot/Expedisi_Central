<?php
session_start();
require_once('koneksi.php');
    $sql ="SELECT * FROM tbl_user WHERE user='$_POST[user]' AND pass='$_POST[pass]'";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);
    if($row['nama']==""){
        echo"Username Atau Password Ada Yang Salah";
    }else{
        echo"sukses";
        $_SESSION['xidlogin'] = $row['id_user'];
    }
?>