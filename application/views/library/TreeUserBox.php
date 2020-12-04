<style type="text/css">
  .img-circle{
    border-radius: 50% !important;
  }
</style>
<?php if (isset($result)) :?>

    <?php 

    $user_picture     = base_url('assets/uploads/user/'.$avatar);

    if( $result == '1' ): 
    
    ?>

    <a href="<?php echo site_url('networktree/'.$userid.'') ?>" style="border: 1px solid #ebebeb;">
      <p title="<?=$fullname?>"><span class="label" style="background-color: <?=$packet_color?>"><?php echo strtoupper(substr($fullname, 0 , 10).''.$a = (strlen($fullname) > 10)? '...' : ''); ?></span></p>
      <img class="img-thumbnail img-circle" src="<?php echo $user_picture ?>" width="70px" style="height: 70px !important;"><br><br>
      <?php echo 'IWS'.$pin; ?><br>
      <span style="font-size:9px; margin-top:0px;"><?php echo $leftoffset; ?></span> | <span style="font-size:9px;"><?php echo $rightoffset; ?></span>
    </a>

    <?php else: ?>

        <?php if( $upline == null ):?>
        <a href="javascript:" style="cursor: not-allowed;">
            <p><span class="label" style="background-color: #999">UNAVAILABLE</span></p>
            <img class="img-thumbnail img-circle" src="<?=base_url('assets/img/user_lock.png')?>" width="70"><br>
        </a>
        <?php else: ?>
        <a href="<?php echo site_url('apps/register/'.$upline.'/'.$posisi.'/'.$token.'') ?>">
            <!-- <span class="label label-danger">NOT REGISTERED</span><br> -->
            <p><span class="label label-warning">DAFTAR BARU</span></p>
            <img class="img-thumbnail img-circle" src="<?=base_url('assets/img/user_plus.png')?>" width="70"><br>
        </a>
        <?php endif; ?>
    
    <?php endif; ?>


<?php endif; ?>