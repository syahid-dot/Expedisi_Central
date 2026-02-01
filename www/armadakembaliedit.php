<?php
session_start();
if (isset($_SESSION['xidlogin'])=="") {
  header("Location: index.php");
  exit();
}
    require_once('koneksi.php');
    $sql ="SELECT * FROM tbl_suratjalan WHERE id_sj='$_POST[id]'";
    $ret = $db->query($sql);                  
    $row = $ret->fetchArray(SQLITE3_ASSOC);    
?>
<hr>
    <input type="hidden" value="<?php echo"$_POST[id]"; ?>" id="id" autocomplete="off">
    <input type="hidden" value="<?php echo"$row[id_saldo]"; ?>" id="ids" autocomplete="off">
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Tanggal Pulang</label>
  <div class="col-sm-10">
    <input type="date" class="form-control" placeholder="Tanggal Pulang" id="pulangx" value="<?php echo"$row[tgl_pulang]"; ?>" autocomplete="off">
  </div>
</div>
<span id="npulang" style="color:red;display:none;">Tanggal Pulang Belum Diisi</span>
<div class="mb-3 row">
    <label class="col-sm-2 col-form-label">Jenis Muatan</label>
    <div class="col-sm-10">
      <select class="form-control" id="jenis">
        <option value="">Pilih Jenis Muatan</option>
        <?php
       $sql ="SELECT mitra FROM tbl_mitra";
       $ret = $db->query($sql);                  
       while($rows = $ret->fetchArray(SQLITE3_ASSOC)){
      ?>
        <option value="<?php echo"$rows[mitra]"; ?>"<?php if($row['jenismuatan']==$rows['mitra']){ echo"selected"; } ?>><?php echo"$rows[mitra]"; ?></option>
      <?php
       }
      ?>
      </select>
    </div>
</div>
<span id="njenis" style="color:red;display:none;">Jenis Muatan Belum Diisi</span>
<div class="mb-3 row">
    <label class="col-sm-2 col-form-label">Isi Muatan</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" placeholder="Isi Muatan(Sabun, Minuman Dll)" id="isi" value="<?php echo"$row[isimuatan]"; ?>" autocomplete="off">
    </div>
</div>
<span id="nisi" style="color:red;display:none;">Isi Muatan Belum Diisi</span>
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">No Shipment</label>
  <div class="col-sm-10">
    <input type="text" class="form-control" placeholder="Nomor Shipment" id="shipment" value="<?php echo"$row[shipment]"; ?>" autocomplete="off">
  </div>
  **Penulisan Batal jangan disingkat dan Tanpa Spasi
</div>
<span id="nshipment" style="color:red;display:none;">Nomor Shipment Belum Diisi</span>
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Berat Muatan</label>
  <div class="col-sm-6">
    <input type="number" class="form-control" placeholder="Berat Muatan" id="berat" value="<?php echo"$row[berat]"; ?>" autocomplete="off">
  </div>
  <div class="col-sm-4">
    <input type="text" class="form-control" value="KG" id="satuan" readonly="readonly">
  </div>
</div>
<span id="nberat" style="color:red;display:none;">Berat Muatan Belum Diisi</span>
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Tanggal Kirim</label>
  <div class="col-sm-10">
    <input type="date" class="form-control" placeholder="Tanggal Kirim" id="kirim" value="<?php echo"$row[tgl_kirim]"; ?>" autocomplete="off">
  </div>
</div>
<span id="nkirim" style="color:red;display:none;">Tanggal Kirim Belum Diisi</span>
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Rute Pulang</label>
  <div class="col-sm-10">
      <select class="form-control" id="rutepulang">
          <option value="">Pilih Rute Kota Pulang</option>
        <?php
        $sql ="SELECT namakota FROM tbl_kotarute";
        $ret = $db->query($sql);                  
        while($rows = $ret->fetchArray(SQLITE3_ASSOC)){
        ?>
          <option value="<?php echo"$rows[namakota]"; ?>"<?php if($rows['namakota']==$row['rutepulang']){ echo"selected"; } ?>><?php echo"$rows[namakota]"; ?></option>
        <?php
        }
        ?>
      </select>
  </div>
</div>
<span id="nrutepulang" style="color:red;display:none;">Rute Muatan Pulang Belum Diisi</span>
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Nominal Uang</label>
  <div class="col-sm-10">
    <input type="text" class="form-control" placeholder="Nominal Uang Pulang" id="uangpulang" value="<?php echo"$row[uang_pulang]"; ?>" autocomplete="off">
  </div>
</div>
<span id="nuangpulang" style="color:red;display:none;">Nominal Belum Diisi</span>
<div class="mb-3 row">
  <label class="col-sm-2 col-form-label">Ongkos Pulang</label>
  <div class="col-sm-10">
    <input type="text" class="form-control" placeholder="Nominal Ongkos Pulang" id="ongkos" value="0" autocomplete="off">
  </div>
</div>
**Di cek lagi perhitungannya
<span id="nongkos" style="color:red;display:none;">Ongkos Pulang Belum Diisi</span>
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
    var rupiah = document.getElementById('uangpulang');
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
  $("#rutepulang").prop("disabled",true);
  $("#berat").prop("disabled",true);
  $("#jenis").change(function(){
    $("#rutepulang").prop("disabled",false);
    $("#berat").prop("disabled",false);
  });
  $("#rutepulang").change(function(){
    var jenis = $("#jenis").val();
    var berat = $("#berat").val();
    var rute = $("#rutepulang").val();
    $.ajax({
      url : "rumusongkosget.php",
      method : "POST",
      data : {"jenis":jenis, "berat":berat, "rute":rute},
      success: function(data){
        $('#ongkos').val(data);
      },
    })    
  });
  $("#ubah").click(function(){
    var id = $("#id").val();
    var ids = $("#ids").val();
    var pulang = $("#pulangx").val();
    var jenis = $("#jenis").val();
    var isi = $("#isi").val();
    var shipment = $("#shipment").val();
    var berat = $("#berat").val();
    var kirim = $("#kirim").val();
    var rute = $("#rutepulang").val();
    var uang = $("#uangpulang").val();
    var ongkos = $("#ongkos").val();
    if(pulang.length==""){
      $("#npulang").show();
      $("#npulang").fadeOut(3000);
      $("#pulangx").focus();
    }else if(jenis.length==""){
      $("#njenis").show();
      $("#njenis").fadeOut(3000);
      $("#jenis").focus();
    }else if(isi.length==""){
      $("#nisi").show();
      $("#nisi").fadeOut(3000);
      $("#isi").focus();
    }else if(shipment.length==""){
      $("#nshipment").show();
      $("#nshipment").fadeOut(3000);
      $("#shipment").focus();
    }else if(berat.length==""){
      $("#nberat").show();
      $("#nberat").fadeOut(3000);
      $("#berat").focus();
    }else if(kirim.length==""){
      $("#nkirim").show();
      $("#nkirim").fadeOut(3000);
      $("#kirim").focus();
    }else if(rute.length==""){
      $("#nrutepulang").show();
      $("#nrutepulang").fadeOut(3000);
      $("#rutepulang").focus();
    }else if(uang.length==""){
      $("#nuangpulang").show();
      $("#nuangpulang").fadeOut(3000);
      $("#uangpulang").focus();
    }else if(ongkos.length==""){
      $("#nongkos").show();
      $("#nongkos").fadeOut(3000);
      $("#ongkos").focus();
    }else{
      $("#ubah").prop("disabled",true);
      $("#animasix").show();
      $.ajax({
        url : "crud_suratjalan.php",
        method : "POST",
        data : {
          "id":id,
          "ids":ids,
          "pulang":pulang,
          "jenis":jenis,
          "isi":isi,
          "shipment":shipment,
          "berat":berat,
          "kirim":kirim,
          "rute":rute,
          "uang":uang,
          "ongkos":ongkos,
          "status":"pulang"
        },
        success: function(data){
          window.location = "armadakembali.php"		
        }
      });
    }
  })
  </script>