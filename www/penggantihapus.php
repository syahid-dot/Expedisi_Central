<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
    require_once('koneksi.php');
    $sql ="SELECT * FROM tbl_pengeluaran WHERE id_pengeluaran='$_POST[id]'";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);    
?>
<hr>
Yakin Mau Dihapus..?
<br>
<?php
echo"TANGGAL = $row[tanggal] | Banyaknya = $row[jumlah] | PERBAIKAN = $row[nama] | BIAYA = $row[biayatunai]";
?>
    <input type="hidden" value="<?php echo"$_POST[id]"; ?>" id="id" autocomplete="off">
    <input type="hidden" value="<?php echo"$row[id_saldo]"; ?>" id="ids" autocomplete="off">
<div class="modal-footer">
  <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
  <button type="submit" class="btn btn-primary" id="proseshapus">Hapus</button>
</div>  
<script type="text/javascript">
  $("#proseshapus").click(function(){
    var id = $("#id").val();
    var ids = $("#ids").val();
      $("#proseshapus").prop("disabled",true);
      $("#animasi").show();
      $.ajax({
        url : "crud_pengganti.php",
        method : "POST",
        data : {
          "id":id,     
          "ids":ids,
          "status":"hapus"
        },
        success: function(data){
          window.location = "pengganti.php"		
        }
      });
  })
  </script>