
<div class="card">
  <ul class="list-group list-group-flush">
  	<?php 
			foreach($this->db->get_where('master_voucher', ['voucher_userid' => secureid(), 'voucher_status' => 'T'])->result() as $data){
		?>
    	<li class="list-group-item">
    		<?=$data->voucher_code?> <br>
    		<i style="font-size: 10px">Potongan Hingga <?=uang($data->voucher_value)?></i>
    		<input type="hidden" id="voucher<?=$data->voucher_id?>" data-nomor="<?=$data->voucher_id?>" value="<?=$data->voucher_code?>">
    		<span class="float-right">
  				<button class="btn btn-sm copy btn-success" data-clipboard-action="copy" data-clipboard-text="<?=$data->voucher_code?>">Gunakan</button>
    		</span></li>
  <?php } ?>
  </ul>
</div>

<script type="text/javascript">
	var clipboard = new ClipboardJS('.copy');
		clipboard.on('success', function(e) {
		    copyTextToClipboard(e.text); 
		    $('#modal_voucher').modal('toggle');
		    $('#voucher').val(e.text);
		});
		

	function fallbackCopyTextToClipboard(text) {
	  var textArea = document.createElement("textarea");
	  textArea.value = text;
	  
	  // Avoid scrolling to bottom
	  textArea.style.top = "0";
	  textArea.style.left = "0";
	  textArea.style.position = "fixed";

	  document.body.appendChild(textArea);
	  textArea.focus();
	  textArea.select();

	  try {
	    var successful = document.execCommand('copy');
	    var msg = successful ? 'successful' : 'unsuccessful';
	    // console.log('Fallback: Copying text command was ' + msg);
	  } catch (err) {
	    // console.error('Fallback: Oops, unable to copy', err);
	  }

	  document.body.removeChild(textArea);
	}
	function copyTextToClipboard(text) {
	  if (!navigator.clipboard) {
	    fallbackCopyTextToClipboard(text);
	    return;
	  }
	  navigator.clipboard.writeText(text).then(function() {
	    // console.log('Async: Copying to clipboard was successful!');
	  }, function(err) {
	    // console.error('Async: Could not copy text: ', err);
	  });
	}
</script>