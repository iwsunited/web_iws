<hr>
<?=$this->load->view('library/kode_etik', ['height' => '40vh'], true);?>
<hr>
<?= form_open('', ['id' => 'form_register']); ?>
<div class="row " style="margin: 30px 0 35px 0;">
	<div class="col-md-12 col-lg-12">
		<table width="100%" >
			<tr style="vertical-align: top">
				<td><input type="checkbox" id="setuju1" name="setuju1" required=""></td>
				<td style="margin-left: 8px"> <label for="setuju1">Saya setuju untuk melakukan pembelian formulir pendaftaran seharga Rp. 100.000</label></td>
			</tr>
			<tr style="vertical-align: top">
				<td><input type="checkbox" id="setuju3" name="setuju3" required=""></td>
				<td style="margin-left: 8px"> <label for="setuju3">Saya setuju untuk melakukan pembelian pertama guna mengaktifkan ID</label></td>
			</tr>
			<tr style="vertical-align: top">
				<td><input type="checkbox" id="setuju4" name="setuju4" required=""></td>
				<td style="margin-left: 8px"> <label for="setuju4">Saya setuju untuk melakukan aktifasi (mensponsori) minimal 2 orang 1 di kiri dan 1 di kanan untuk mendapat bonus pasangan</label></td>
			</tr>
			<tr style="vertical-align: top">
				<td><input type="checkbox" id="setuju5" name="setuju5" required=""></td>
				<td style="margin-left: 8px"> <label for="setuju5">Saya setuju untuk menjadi anggota member IWS. dan telah memahami tentang kode etik perusahaan. apabila saya melanggar maka saya bersedia di berikan sanksi dari perusahaan sesuai dengan yang telah di jelaskan dalam kode etik. dan apabila dalam 60 hari yang  saya tidak melakukan Pembelian Produk Pertama maka Saya tidak keberatan ID saya di Hapus.</label></td>
			</tr>
			<tr style="vertical-align: top">
				<td><input type="checkbox" id="setuju6" name="setuju6" required=""></td>
				<td style="margin-left: 8px"> <label for="setuju6">Saya setuju bahwa apabila dalam kurun waktu 24 Jam akun tidak diaktifasi maka akan otomatis dihapus oleh system</label></td>
			</tr>
			<tr style="vertical-align: top">
				<td><input type="checkbox" id="setuju2" name="setuju2" required=""></td>
				<td style="margin-left: 8px"> <label for="setuju2">Saya setuju untuk mentaati segala macam syarat dan ketentuan</label></td>
			</tr>
			
		</table>
		</div>
		<div class="col-md-12 col-lg-12 text-center">
		<a href="<?=base_url('networktree')?>" class="btn btn-danger" style="min-width:200px; margin: 5px 0;">
			<i class="fa fa-history"></i> Kembali
		</a>
		<?php 
			$harga_join = option('harga_join_iws');
				?>
				
				<input type="hidden" name="upline" value="<?=$upline?>">
				<input type="hidden" name="posisi" value="<?=$posisi?>">
				<input type="hidden" name="pcc" value="<?=$pcc?>">
				<button type="submit" class="btn btn-success" style="min-width:200px;"><i class="fa fa-check"></i> Setuju</a>
				<?=form_close()?>
				<script type="text/javascript">
		      $('#form_register').submit(function(event) {
		        event.preventDefault();
		        $('body').loading();
		        $.ajax({
		          url: '<?php echo base_url('paymentdata/register') ?>',
		          type: 'post',
		          dataType: 'json',
		          data: $('#form_register').serialize(),
		        })
		        .done(function( data ) {
		          $('input[name=csrf_iws]').val( data.csrf_data );
		          if (data.model == 'free') {
		          	Swal.fire({
                  title: data.heading,
                  html: data.message,
                  icon: data.type
                }).then(function(){
                  location.href = "<?=base_url('register/'.$upline.'/'.$posisi.'/'.$pcc.'?default=true')?>";
                });
		          }else{
			          if (data.status == false) {
			            Swal.fire({
			              title: data.heading,
			              html: data.message,
			              icon: data.type
			            })
			          }else{
			            function pembayaran(result_data, status){
			              $.ajax({
			                url: '<?=base_url('payment/apis/paymentsmodel/handling')?>',
			                type: 'get',
			                dataType: 'json',
			                data: {result_data, status},
			              })
			              .done(function(dataPembayaran) {
			                $('input[name=csrf_iws]').val( dataPembayaran.csrf_data );
			                Swal.fire({
			                  title: dataPembayaran.heading,
			                  html: dataPembayaran.message,
			                  icon: dataPembayaran.type
			                }).then(function(){
			                  location.reload();
			                });
			              })
			            }
			            snap.pay(data.snap, {
			              onSuccess: function(result){
			                pembayaran(result, 'success');
			              },
			              onPending: function(result){
			                pembayaran(result, 'pending');
			              },
			              onError: function(result){
			                pembayaran(result, 'failed');
			              }
			            });
			            
			          }
			        }

		        })
		        .always(function(){
		          $('body').loading('stop');
		        });

		      });
		    </script>
				<?php
			
		?>
	</div>
</div>


<?php /*
<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body" style="height: 60vh">
      	<style type="text/css">
      		#page-container{
      			height: 60vh !important;
      		}
      	</style>
				<?=$this->load->view('library/kode_etik', [], true);?>
			</div>
		</div>
	</div>
</div>

<div class="row " style="margin: 10px 0 35px 0;">
	<div class="col-md-12 col-lg-12 text-center">
		<a href="<?=base_url('apps/networktree')?>" class="btn btn-danger" style="min-width:200px; margin: 5px 0;">
			<i class="fa fa-history"></i> Kembali
		</a>
		<a href="<?=base_url( uri_string().'?default=true' )?>" class="btn btn-success" style="min-width:200px;">
			<i class="fa fa-check"></i> Setuju
		</a>
	</div>
</div>
*/ ?>