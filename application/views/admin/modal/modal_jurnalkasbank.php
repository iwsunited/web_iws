<?=form_open('', ['id' => 'modaljurnalumum']);?>
	<?php 
		$a = 'Debit';
		$b = 'Kredit';
		$c = 'Diterima Dari';
		$mode = 'insertjurnalkasbank';
		$produkcat = '';
		$db_nominal = 0;
		$db_model = 'kredit';
		$statuss = 'pending';
		if (get('id') != ''){
			$mode = 'updatejurnalkasbank';
			$jurmum = $this->db->get_where('office_keuanganjurnalumum', ['keuanganjurnalumum_id' => get('id')])->row();
			echo form_hidden('id', $jurmum->keuanganjurnalumum_id);
			$db_costcenter = $jurmum->keuanganjurnalumum_costcenter;
			$db_type = $jurmum->keuanganjurnalumum_type;
			$db_tgltrx = date('Y-m-d', strtotime($jurmum->keuanganjurnalumum_date));
			$db_ket = $jurmum->keuanganjurnalumum_ket;
			$db_diberikan = $jurmum->keuanganjurnalumum_diberikan;
			$db_akun = $jurmum->keuanganjurnalumum_kodeakun.'|'.$jurmum->keuanganjurnalumum_akun;
			$db_akun_nama = $jurmum->keuanganjurnalumum_akun;
			$data_table = $jurmum->keuanganjurnalumum_data;
			$db_nominal = $jurmum->keuanganjurnalumum_nominal;
			$db_model = ($db_type == 'BKM')? 'kredit' : 'debit';
			$statuss = $jurmum->keuanganjurnalumum_status;

			if ($db_type == 'BKK'){
				$a = 'Kredit';
				$b = 'Debit';
				$c = 'Diberikan Kepada';
				$db_model = 'debit';
			}
		}
	?>

	<script type="text/javascript">
    function getDataProduk(argument) {
      $.ajax({
      	data: {param1: 'kode'},
        dataType: 'json',
        type: 'get',
        url:"<?=base_url('admindata/main/get_all_akun')?>",
        success:function(result){
          $("#kode").autocomplete({
            source: result,
            autoFill: true,
            autoFocus: true,
            minLength: 0,
            mustMatch: true
          }).dblclick(function() {
              $(this).autocomplete("search");
          }).data("ui-autocomplete")._renderItem = function (ul, item) {
			        if(item.disabled == 'disabled'){
			            return $('<li class="ui-state-disabled">'+item.label+'</li>').appendTo(ul);
			        }else{
			            return $("<li class='ui-menu-item'>")
			            .append('<div id="ui-id-'+item.id+'" tabindex="-1" class="ui-menu-item-wrapper">'+ item.label +'</div>')
			            .appendTo(ul);
			        }
			    };
        }
      });
    }
    function getDataProduk2(argument) {
      $.ajax({
      	data: {param1: 'kode', param2: 'kasbank'},
        dataType: 'json',
        type: 'get',
        url:"<?=base_url('admindata/main/get_all_akun')?>",
        success:function(result){
          $("#kodeAtas").autocomplete({
            source: result,
            autoFill: true,
            autoFocus: true,
            minLength: 0,
            mustMatch: true
          }).dblclick(function() {
              $(this).autocomplete("search");
          }).data("ui-autocomplete")._renderItem = function (ul, item) {
			        if(item.disabled == 'disabled'){
			            return $('<li class="ui-state-disabled">'+item.label+'</li>').appendTo(ul);
			        }else{
			            return $("<li class='ui-menu-item'>")
			            .append('<div id="ui-id-'+item.id+'" tabindex="-1" class="ui-menu-item-wrapper">'+ item.label +'</div>')
			            .appendTo(ul);
			        }
			    };
        }
      });
    }
    $(function() {
    	getDataProduk();
    	getDataProduk2();
    });
  </script>

	<div class="table-responsive">
		<table class="table table-hover">
			<caption><i class="star"></i> is Mandatory</caption>
		  <tbody>
		    <tr>
		    	<th scope="row"><label for="diberikan_ke" id="tx_diberikan"><?=$c?> <i class="star"></i></label></th>
		      <td>
		      	<input type="text" name="diberikan_ke" id="diberikan_ke" value="<?=(isset($db_diberikan))? $db_diberikan : ''?>" required readonly class="form-control">
		      </td>
		      <th scope="row"><label for="tgl_trx">Tanggal trx. <i class="star"></i></label></th>
		      <td><input type="date" readonly name="tgl_trx" id="tgl_trx" value="<?=(isset($db_tgltrx))? $db_tgltrx : date('Y-m-d')?>" required class="form-control"></td>
		    </tr>
		    <tr>
		    	<th scope="row"><label for="kodeAtas">Pilih Akun / No. Perkiraan<i class="star"></i></label></th>
		      <td width="40%">
		      	<input type="text" readonly id="kodeAtas" name="kodeatas" value="<?=(isset($db_akun))? $db_akun : '' ?>" class="form-control">
		      </td>
		      <th scope="row"><label for="nominal" class="tx_nominal">Nominal <?=$a?> <i class="star"></i></label></th>
		      <td><input type="text" readonly name="nominal" id="nominal" value="<?=(isset($db_nominal))? $db_nominal : '' ?>" required class="form-control"></td>
		    </tr>
		    <tr>
		      <th scope="row"><label for="ket">Keterangan <i class="star"></i></label></th>
		      <td colspan="3"><textarea readonly name="ket" id="ket" class="form-control"><?=(isset($db_ket))? $db_ket : ''?></textarea></td>
		    </tr>
		    <tr>
		    	<td colspan="4">
		    		<table id="adding_table" width="100%">
		    			<tr>
		    				<th width="40%">Kode Perkiraan</th>
		    				<th width="25%">Keterangan</th>
		    				<th width="15%" class="tx_table"><?=$b?></th>
		    				<th width="5%">Opsi</th>
		    			</tr>
		    			<?php 
		    				$total = 0;
		    				if (isset($data_table)){
		    					foreach (json_decode($data_table) as $data) {
		    						$uang = ($data->debit == 0)? $data->kredit : $data->debit;
		    						$total += $uang;
		    						if (($db_akun_nama == $data->name)){
		    							 continue;
		    						}
		    						echo '<tr id="'.$data->id.'"><td>'.$data->kode .' | '. $data->name.'</td><td>'.$data->ket.'</td><td>'.uang($uang).'</td><td><a href="javascript:void(0)" onclick="hapusstokbarang(this,'.$uang.')"><i class="fa fa-trash-o"></i></a></td>'.form_hidden('i_id[]', $data->id).form_hidden('i_kode[]', $data->kode).form_hidden('i_name[]', $data->name).form_hidden('i_ket[]', $data->ket).form_hidden('i_debit[]', $data->debit).form_hidden('i_kredit[]', $data->kredit).'</tr>';
		    					}
		    				}
		    			?>
		    		</table>
		    	</td>
		    </tr>
		  </tbody>
		  <tfoot>
		  	<tr>
		  		<th colspan="3" class="text-right"><h3> Total </h3><input type="hidden" id="total_nominal" value="0"></th>
		  		<th colspan="2" id="text_nominal"><h3><?=uang($total/2)?></h3></th>
		  	</tr>
		  </tfoot>
		</table>
		<hr>
		<input <?=($statuss!='pending')? 'disabled' : ''?> class="float-right btn btn-success" type="submit" onclick="mybutton='TRANSFER'" value="TRANSFER">
		<input <?=($statuss=='pending')? 'disabled' : ''?> class="float-right btn btn-warning mr-2" type="submit" onclick="mybutton='PENDING'" value="PENDING">
	</div>

<?=form_close();?>

<script type="text/javascript">
	mybutton = 'PENDING';
	$('.pilihanType').click(function(event) {
		if ($(this).data('name') == 'in'){
			$('#tx_diberikan').html('Diterima Dari <i class="star"></i>');
			$('.tx_nominal').html('Nominal Debit <i class="star"></i>');
			$('.tx_table').html('Kredit');
			$('#modeluang').val('kredit');
		}else{
			$('#tx_diberikan').html('Diberikan Kepada <i class="star"></i>');
			$('.tx_nominal').html('Nominal Kredit <i class="star"></i>');
			$('.tx_table').html('Debit');
			$('#modeluang').val('debit');
		}
	});

	// $('.mybutton').click(){
	// 	mybutton = $(this).val();
	// }

	$(document).ready(function() {

   	const autoNumericOptionsEuro = {
       digitGroupSeparator        : '.',
       decimalCharacter           : ',',
       decimalCharacterAlternative: '.',
       currencySymbol             : '',
   	};

   	// Initialization
   	new AutoNumeric('#nominal', autoNumericOptionsEuro);

  });

	$('#modaljurnalumum').submit(function(event) {
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('admindata/transfer_bkk') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: $('#modaljurnalumum').serialize()+'&mybutton='+mybutton,
		})
		.done(function( data ) {
		  Swal.fire({
		    title: data.heading,
		    html: data.message,
		    icon: data.type
		  }).then(function(){
		    if (data.status) {
		    	$('#closeModal').click();
		  		$('#data_table').DataTable().ajax.reload(null, false);  
		    }
		  })
		})
		.always(function(){
		  $('body').loading('stop');
		});
	});
</script>