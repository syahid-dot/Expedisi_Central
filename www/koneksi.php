<?php
   class MyDB extends SQLite3 {
      function __construct() {
         $this->open('database/expedisi.db');
      }
   }
   $db = new MyDB();
   if(!$db) {
      echo $db->lastErrorMsg();
   } else {
      echo "";
   }
?>