<style type="text/css">
  .img-circle{
    border-radius: 50% !important;
  }
  .text-responsive{
    font-size: 0.8vw ;
    margin-top:0px;
    text-align: left;
    font-family: arial; 
    color: #000;
  }
</style>
<?php if (isset($result)) :?>

    <?php 

    $user_picture     = base_url('assets/uploads/user/'.$avatar);

    if( $result == '1' ): 
    
			if (strtoupper($fullname) == 'BANNED'){
			?>
			<a href="javascript:" style="cursor: not-allowed;" class="treebox treebox-unavailable">
            <p><span class="label" style="background-color: #999">UNAVAILABLE</span></p>
            <img class="img-thumbnail img-circle" src="<?=base_url('assets/img/user_lock.png')?>" width="70"><br>
        </a>
    <?php }else{ ?>
      <?php 
        $warnaBeck = 'treebox-member';
        $getsss = $this->widgetmodel->getActiveRO($userid);
        if ($getsss == 'Aktif'){
          $warnaBeck = 'treebox-ro';
        }
      ?>
    <a href="<?php echo base_url('networktree/'.$userid.'') ?>" style="border: 1px solid #ebebeb;" class="treebox <?=$warnaBeck?>"> <?=$this->widgetmodel->getActiveRO($userid);?>
      <p title="<?=$fullname?>"><span class="label" style="background-color: #0099ff"><?=character_limiter($fullname, 10); ?></span></p>
      <p>
      <?php
        if (($userid == secureid()) || ($this->session->userdata('type') == 'admin')){
          $this->db->where('bv_userid', $userid);
          $get = $this->db->get('master_bv');
          if ($get->num_rows() != 0){
            $mybv = $get->row()->bv_amount;
            if ($this->session->userdata('type') == 'admin'){
              echo $mybv; 
            }else{
              echo $mybv = ($mybv > 5000)? 5000 : $mybv;
            }
          }else{
            echo '0';
          }
          echo ' BV';
        }
        ?></p>
      <img class="img-thumbnail img-circle" src="<?php echo $user_picture ?>" width="70px" style="height: 70px !important;"><br><br>
      <?php echo $pin; ?><br>
      <hr style="margin : 2px">
      <div class="text-responsive" style="width: 88px">
        <span><i class="fa fa-arrow-left"></i> : <?php echo bv_number($leftoffset). ' BV'; ?></span> <br>
        <span><i class="fa fa-arrow-right"></i> : <?php echo bv_number($rightoffset). ' BV'; ?></span>
      </div>
    </a>

    <?php }
		else: ?>
      <?php 
        // CEK BV
        $this->db->where('bv_userid', $upline);
        $cekbv = $this->db->get('master_bv');
        if ($cekbv->num_rows() > 0){
          if ($cekbv->row()->bv_amount < 1){
            $upline = null;
          }
        }else{
          $upline = null;
        }


      ?>
        <?php if( $upline == null ):?>
        <a href="javascript:" style="cursor: not-allowed;" class="treebox treebox-unavailable">
            <p><span class="label" style="background-color: #999">UNAVAILABLE</span></p>
            <img class="img-thumbnail img-circle" src="<?=base_url('assets/img/user_lock.png')?>" width="70"><br>
        </a>
        <?php else: ?>
          <?php 
            $this->db->where([
              'register_upline' => $upline,
              'register_posisi' => $posisi]
            );
            $cek = $this->db->get('master_register');
            $claimable = false;
            $time = '';
            if ($cek->num_rows() > 0){
              $data = $cek->row();
              $now = strtotime(date('Y-m-d H:i:s'));
              $end = strtotime($data->register_end) ;
              $diff = abs($end - $now); 
              $years = floor($diff / (365*60*60*24));  
              $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
              $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24)); 
              $hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));  
              $minutes = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
              $seconds = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $minutes*60));
              $time =  'LIMIT WAKTU : <br>'.$hours.' Jam '.$minutes.' Menit';
              if ($data->register_secureid == $this->session->userdata('secure_id')){
                if ($data->register_statuspembayaran == 'success'){
                  $claimable = true;
                  $pcc = $this->jaringanmodel->cek_posisi_sponsor($data->register_upline,$data->register_posisi);
                  $url = base_url('register/'.$data->register_upline.'/'.$data->register_posisi.'/'.$pcc.'?default=true');
                  $text = 'LANJUT DAFTAR';
                  $warna = 'danger';
                  $daftar = true;
                }else{
                  $claimable = true;
                  $text = 'LANJUT DAFTAR';
                  $warna = 'danger';
                  $daftar = true;
						 $pcc = $this->jaringanmodel->cek_posisi_sponsor($data->register_upline,$data->register_posisi);
                  $url = base_url('register/'.$data->register_upline.'/'.$data->register_posisi.'/'.$pcc.'?default=true');

                }
              }else{
                $claimable = false;
              }
            }else{
              $claimable = true;
              $text = 'DAFTAR BARU';
              $daftar = false;
              $warna = 'warning';
              $pcc = $this->jaringanmodel->cek_posisi_sponsor($upline,$posisi);
              $url = base_url('register/'.$upline.'/'.$posisi.'/'.$pcc);
            }

          ?>
          <?php if ($claimable == false){ ?>
            <a href="javascript:" style="cursor: not-allowed;" class="treebox treebox-available">
              <p><span class="label blink_me" >PENDING</span><p><?=$time?></p></p>
              <img class="img-thumbnail img-circle" src="<?=base_url('assets/img/user_lock.png')?>" width="70"><br>
            </a>
          <?php }else{ ?>
            <a href="<?=$url?>" style="border: 1px solid #ebebeb;" class="treebox treebox-available">
              <p><span class="label label-<?=$warna?> <?=($daftar)? 'blink_me2' : '' ?>"><?=$text?></span><p><?=$time?></p></p>
              <img class="img-thumbnail img-circle" src="<?=base_url('assets/img/user_plus.png')?>" width="70"><br>
            </a>
          <?php } ?>
        <?php endif; ?>
    
    <?php endif; ?>


<?php endif; ?>