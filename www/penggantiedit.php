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
    <input type="hidden" value="<?php echo"$_POST[id]"; ?>" id="id" autocomplete="off">
    <input type="hidden" value="<?php echo"$row[id_saldo]"; ?>" id="ids" autocomplete="off">
    <div class="modal-body">
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Tanggal</label>
      <div class="col-sm-10">
        <input type="date" class="form-control" placeholder="Tanggal" id="tanggalx" value="<?php echo"$row[tanggal]"; ?>" autocomplete="off">
      </div>
    </div>
    <span id="ntanggalx" style="color:red;display:none;">Tanggal Belum Diisi</span>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Nopol</label>
      <div class="col-sm-10">
      <select class="form-control" id="nopolx">
          <option value="">Pilih Nopol Truck</option>
        <?php
        $sql ="SELECT * FROM tbl_nopol ORDER BY nopolx ASC";
        $nopol = $db->query($sql);                  
        while($rows = $nopol->fetchArray(SQLITE3_ASSOC) ) {
        ?>
          <option value="<?php echo"$rows[nopolx]"; ?>"<?php if($rows['nopolx']==$row['nopol']){ echo"selected"; } ?>><?php echo"$rows[nopolx]"; ?></option>
        <?php
        }
        ?>
      </select>
	  </div>
	</div>    
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Banyaknya</label>
      <div class="col-sm-10">
        <input type="number" class="form-control" placeholder="Banyaknya" id="banyakx" value="<?php echo"$row[jumlah]"; ?>" autocomplete="off">
      </div>
    </div>
    <span id="nbanyakx" style="color:red;display:none;">Banyaknya Belum Diisi</span>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Keterangan</label>
      <div class="col-sm-10">
        <textarea class="form-control" id="namax"><?php echo"$row[nama]"; ?></textarea> 
      </div>
    </div>
    <span id="nnamax" style="color:red;display:none;">Keterangan Belum Diisi</span>                               
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Biaya Pengganti</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" placeholder="Masukan Biaya Pengganti" id="nominalx" value="<?php echo"$row[biayatunai]"; ?>" autocomplete="off">
      </div>
    </div>
    <span id="nnominalx" style="color:red;display:none;">Biaya Pengganti Belum Diisi</span>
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
    var nopol = $("#nopolx").val();
	  var banyak = $("#banyakx").val();
    var nama = $("#namax").val();    
    var nominal = $("#nominalx").val();
    if(tanggal.length==""){
      $("#ntanggalx").show();
      $("#ntanggalx").fadeOut(3000);
      $("#tanggalx").focus();
    }else if(banyak.length==""){
      $("#nbanyakx").show();
      $("#nbanyakx").fadeOut(3000);
      $("#banyakx").focus();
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
        url : "crud_pengganti.php",
        method : "POST",
        data : {
          "id":id,
          "ids":ids,
          "tanggal":tanggal,
          "nopol":nopol,
		      "banyak":banyak,
          "nama":nama,
          "nominal":nominal,
          "status":"update"
        },
        success: function(data){
          window.location = "pengganti.php"		
        }
      });
    }
  })
  </script>