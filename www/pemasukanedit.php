<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
    require_once('koneksi.php');
    $sql ="SELECT * FROM tbl_kasmasuk WHERE id_kasmasuk='$_POST[id]'";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);    
?>
<hr>
    <input type="hidden" value="<?php echo"$_POST[id]"; ?>" id="id" autocomplete="off">
    <input type="hidden" value="<?php echo"$row[id_saldo]"; ?>" id="ids" autocomplete="off">
    <div class="modal-body">
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Tanggal Kas</label>
      <div class="col-sm-10">
        <input type="date" class="form-control" placeholder="Tanggal Kas" id="tanggalx" value="<?php echo"$row[tanggal]"; ?>" autocomplete="off">
      </div>
    </div>
    <span id="ntanggalx" style="color:red;display:none;">Tanggal Kas Belum Diisi</span>
    <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Jenis Kas</label>
        <div class="col-sm-10">
          <select class="form-control" id="jenisx">
            <option value="">Pilih Jenis Kas</option>
            <option value="tunai" <?php if($row['jeniskas']=='tunai'){ echo"selected"; } ?>>Kas Tunai</option>
            <option value="sangu" <?php if($row['jeniskas']=='sangu'){ echo"selected"; } ?>>Kas Sangu</option>
          </select>
        </div>
      </div>
      <span id="njenisx" style="color:red;display:none;">Jenis Kas Belum Dipilih</span>    		  
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Keterangan</label>
      <div class="col-sm-10">
        <textarea class="form-control" id="namax"><?php echo"$row[keterangan]"; ?></textarea> 
      </div>
    </div>
    <span id="nnamax" style="color:red;display:none;">Keterangan Belum Diisi</span>                               
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Nominal Kas</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" placeholder="Masukan Nominal Kas" id="nominalx" value="<?php if($row['jeniskas']=='tunai'){ echo"$row[tunai]"; }else{ echo"$row[sangu]"; } ?>" autocomplete="off">
      </div>
    </div>
    **Perubahan tidak mempengaruhi buku Kas, ketika sudah closing....
    <span id="nnominalx" style="color:red;display:none;">Nominal Kas Belum Diisi</span>
  </div>  
<div class="modal-footer">
  <span id="animasix" style="display:none;"><img src="animasi.gif" width="50px"/></span>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
  <button type="submit" class="btn btn-primary" id="ubah">Ubah</button>
</div>  
<script type="text/javascript">
  $(document).ready(function() {
    function rubah(angka){
      var reverse = angka.toString().split('').reverse().join(''),
      ribuan = reverse.match(/\d{1,3}/g);
      ribuan = ribuan.join('.').split('').reverse().join('');
      return ribuan;
    }
    var rupiah = document.getElementById('nominalx');
    rupiah.addEventListener('keyup', function(e){	
      var rp = rupiah.value;	
      rupiah.value = formatRupiah(this.value, 'Rp. ');
    });
    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix){
      var number_string = angka.replace(/[^,\d]/g, '').toString(),
      split   		= number_string.split(','),
      sisa     		= split[0].length % 3,
      rupiah     		= split[0].substr(0, sisa),
      ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if(ribuan){
        separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
      }

      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
      return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }
  });
  $("#ubah").click(function(){
    var id = $("#id").val();
    var ids = $("#ids").val();
	  var tanggal = $("#tanggalx").val();
    var jenis = $("#jenisx").val();
    var nama = $("#namax").val();    
    var nominal = $("#nominalx").val();
    if(tanggal.length==""){
      $("#ntanggalx").show();
      $("#ntanggalx").fadeOut(3000);
      $("#tanggalx").focus();
    }else if(jenis.length==""){
      $("#njenisx").show();
      $("#njenisx").fadeOut(3000);
      $("#jenisx").focus();
    }else if(nama.length==""){
      $("#nnamax").show();
      $("#nnamax").fadeOut(3000);
      $("#namax").focus();
    }else if(nominal.length==""){
      $("#nnominalx").show();
      $("#nnominalx").fadeOut(3000);
      $("#nominalx").focus();
    }else{
      $("#ubah").prop("disabled",true);
      $("#animasix").show();
      $.ajax({
        url : "crud_pemasukan.php",
        method : "POST",
        data : {
          "id":id,
          "ids":ids,
		      "tanggal":tanggal,
          "jenis":jenis,
          "nama":nama,
          "nominal":nominal,
          "status":"update"
        },
        success: function(data){
          window.location = "pemasukan.php"		
        }
      });
    }
  })
  </script>