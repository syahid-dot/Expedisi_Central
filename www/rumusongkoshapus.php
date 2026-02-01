<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
    require_once('koneksi.php');
    $sql ="SELECT id_ongkos, tonase, nilai, mitra, namakota FROM tbl_ongkos AS o JOIN tbl_mitra AS m ON o.id_mitra=m.idmitra JOIN tbl_kotarute AS k ON k.idkota=o.id_rute WHERE id_ongkos='$_POST[id]'";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);    
?>
<hr>
Yakin Mau Dihapus..?
<br>
<?php
echo"MITRA = $row[mitra] | RUTE = $row[namakota] | NILAI = ";echo number_format($row['nilai'], 0, ",", ".");
?>
    <input type="hidden" value="<?php echo"$_POST[id]"; ?>" id="id" autocomplete="off">
<div class="modal-footer">
  <span id="animasi" style="display:none;"><img src="animasi.gif" width="50px"/></span>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
  <button type="submit" class="btn btn-primary" id="proseshapus">Hapus</button>
</div>  
<script type="text/javascript">
  $("#proseshapus").click(function(){
    var id = $("#id").val();
      $("#proseshapus").prop("disabled",true);
      $("#animasi").show();
      $.ajax({
        url : "crud_rumusongkos.php",
        method : "POST",
        data : {
          "id":id,
          "status":"hapus"
        },
        success: function(data){
          window.location = "rumusongkos.php"		
        }
      });
  })
  </script>