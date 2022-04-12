<style type="text/css">

    /*Now the CSS*/
    * {margin: 0; padding: 0;}

    .tree ul {
        padding-top: 10px; position: relative; 
        transition: all 0.5s;
        -webkit-transition: all 0.5s;
        -moz-transition: all 0.5s;
        width: 100%;
    }

    .tree li {
        float: left; 
        text-align: center;
        list-style-type: none;
        position: relative;
        padding: 10px 5px 0 0; 
        transition: all 0.5s;
        -webkit-transition: all 0.5s;
        -moz-transition: all 0.5s;
    }

    /*We will use ::before and ::after to draw the connectors*/

    .tree li::before, .tree li::after{
        content: '';
        position: absolute; top: 0; right: 50%;
        border-top: 1px solid #ccc;
        width: 50%; height: 20px;
    }
    .tree li::after{
        right: auto; left: 50%;
        border-left: 1px solid #ccc;
    }

    /*We need to remove left-right connectors from elements without 
    any siblings*/
    .tree li:only-child::after, .tree li:only-child::before {
        display: none;
    }

    /*Remove space from the top of single children*/
    .tree li:only-child{ padding-top: 0;}

    /*Remove left connector from first child and 
    right connector from last child*/
    .tree li:first-child::before, .tree li:last-child::after{
        border: 0 none;
    }
    /*Adding back the vertical connector to the last nodes*/
    .tree li:last-child::before{
        border-right: 1px solid #ccc;
        border-radius: 0 5px 0 0;
        -webkit-border-radius: 0 5px 0 0;
        -moz-border-radius: 0 5px 0 0;
    }
    .tree li:first-child::after{
        border-radius: 5px 0 0 0;
        -webkit-border-radius: 5px 0 0 0;
        -moz-border-radius: 5px 0 0 0;
    }

    /*Time to add downward connectors from parents*/
    .tree ul ul::before{
        content: '';
        position: absolute; top: 0; left: 50%;
        border-left: 1px solid #ccc;
        width: 0; height: 20px;
    }

    .treebox{
        /*border: 1px solid #ccc;*/
        padding: 2px 2px;
        text-decoration: none;
        color: #000;
        font-family: arial, verdana, tahoma;
        font-size: 8px;
        display: inline-block;
        
        border-radius: 5px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        
        transition: all 0.5s;
        -webkit-transition: all 0.5s;
        -moz-transition: all 0.5s;
    }

    /*.treebox:hover, .treebox:hover+ul li a {
        background: #c8e4f8; 
        color: #000; 
        border: 1px solid #94a0b4;
        background: linear-gradient(180deg, rgba(255,0,0,1) 0%, rgba(255,0,0,1) 50%, rgba(255,255,255,1) 50%, rgba(255,255,255,1) 100%);
    }*/

    .treebox:hover{
      color: #000; 
      border: 1px solid #94a0b4;
    }

    .treebox-member{
      background: linear-gradient(180deg, rgba(126,200,200,1) 0%, rgba(126,237,237,1) 50%, rgba(126,237,237,1) 51%);
    }/*
    .treebox-member:hover {
        background: linear-gradient(180deg, rgba(255,0,0,1) 0%, rgba(255,0,0,1) 50%, rgba(255,255,255,1) 50%, rgba(255,255,255,1) 100%);
    }*/

    .treebox-available{
      background: linear-gradient(180deg, rgba(251,251,251,1) 0%, rgba(251,251,251,1) 50%, rgba(251,251,251,1) 51%);
    }
    .treebox-available:hover{
     background: linear-gradient(180deg, rgba(251,251,251,1) 0%, rgba(251,251,251,1) 50%, rgba(251,251,251,1) 51%);
    }

    .treebox-unavailable{
      background: linear-gradient(180deg, rgb(156 152 152) 0%, rgb(156 152 152) 50%, rgb(245 245 245 / 30%) 50%, rgb(245 245 245 / 60%) 100%);
    }
    .treebox-unavailable:hover{
      border: 0px !important;
    }

    .tree li a p span{
      background-color: #ffffffc4 !important;
      color:  #000 !important;
    }
    /*Connector styles on hover*/
    .tree li a:hover+ul li::after, 
    .tree li a:hover+ul li::before, 
    .tree li a:hover+ul::before, 
    .tree li a:hover+ul ul::before{
        border-color:  #94a0b4;
    }

    /*Thats all. I hope you enjoyed it.
    Thanks :)*/

    @media only screen and (max-width: 1250px) {
        .line-4 {
            display:none;
        }
        .text-responsive{
            font-size: 2.3vw  !important;
            margin-top:0px !important;
            text-align: left;
        }
    }

    @media only screen and (max-width: 1126px) {
        .line-4 {
            display:none;
        }
        .text-responsive{
            font-size: 2.3vw  !important;
            margin-top:0px !important;
            text-align: left;
        }
    }

    @media only screen and (max-width: 821px) {
        .line-3 {
            display:none;
        }
        .text-responsive{
            font-size: 2.3vw  !important;
            margin-top:0px !important;
            text-align: left;
        }
    } 

    @media only screen and (max-width: 300px) {
        .line-3 {
            display:none;
        }
        .text-responsive{
            font-size: 2vw  !important;
            margin-top: 0px !important;
            text-align: left;
        }
        .line-2 li{
            width: 50% !important;
        }
        .line-2 li a{
            width: 100% !important;
            height: 200px !important;
            font-size: 7px;
        }
    } 
</style>
 

<?php
    
    # ====================================
    # =           SEARCH MODEL           =
    # ====================================
    
    $search_message     = null;

    if( get('q') ){
        $explode_username   = get('q');

        $this->db->where('secure_username', 'IWS'.$explode_username);
        $this->db->join('master_member', 'secure_member_id = member_id', 'left');
        $get_search         = $this->db->get('master_secure');
        if( $get_search->num_rows() == 0 ){
            $search_message     = alert('error', 'Member tidak ditemukan !');
        }else{
            
            $search_data         = $get_search->row();

            if( $search_data->secure_id < $this->session->userdata('secure_id')  ){
                $search_message     = alert('error', 'Member tidak ditemukan !');
            }else{
                redirect('networktree/' . $search_data->secure_id, 'refresh');
            }

        }

        

    }
    
    # ======  End of SEARCH MODEL  =======
        


    $this->db->where('secure_id', $main_user['userid']);
    $this->db->join('master_member', 'secure_member_id = member_id', 'left');
    $get_upline         = $this->db->get('master_secure')->row();
    if ( $get_upline->secure_upline != 0 ) {
        $upline_status  = TRUE;
        $this->db->join('master_member', 'secure_member_id = member_id', 'left');
        $upline_data    = $this->db->get_where('master_secure', array('secure_id' => $get_upline->secure_upline) )->row();

        $upline_nama    = $upline_data->member_nama;
        $upline_id      = $upline_data->secure_username;
        $upline_userid  = $upline_data->secure_id;

        if ( $main_user['userid'] == $this->session->userdata('secure_id') ) {
            $link_status= FALSE;
        } else{
            $link_status= TRUE;
        }

    } else {
        $upline_status  = FALSE;
    }
    
?>

<div class="row small-spacing">
  <?php if ( $upline_status == TRUE ) : ?>
    <div class="col-md-12 col-xs-12" >
      <div class="card">
        <div class="card-body"> 
          <div class="row">
            <div class="col-lg-12 align-self-center">
              <div class="panel panel-default">
                <div class="panel-body no-padding text-center">
                  <strong>DATA UPLINE</strong><br/>
                  Nama : <?=$upline_nama?><br/>
                  ID : <?=$upline_id?><br/>
                  <?php if( $link_status == TRUE ): ?>
                  
                    <a href="<?=base_url('networktree/'.$upline_userid.'')?>">Lihat Jaringan</a>
                  
                  <?php endif; ?>
                </div>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?> 
  <div class="col-md-12 col-xs-12" >
    <div class="card">
      <div class="card-body">
        <div class="d-md-flex align-items-center">
          <div class="text-center" style="margin: 0 auto;display: table;">
            <div class="trees" style=" display: inline-flex; width: 100%;">
              <ul style="display:inline-block;">
                <?php echo $this->session->flashdata('message'); ?>
                <?php echo $search_message; ?>

                <?php echo form_open('', ['method' => 'get', 'class' => 'text-center']); ?>
                <div class="row">
                    <div class="col-lg-4 col-sm-1"></div>
                    <div class="col-lg-4 col-sm-10">
                      <label for="search">Pencarian Berdasar PIN:</label>
                      <div class="input-group">
                          <span class="input-group-text" id="basic-addon1">IWS</span>
                          <input type="number" name="q" id="search" class="form-control text-center text-uppercase" placeholder="XXXXXXX" required="required">
                          <button class="input-group-text btn-success" style="cursor: pointer;" id="basic-addon1">CARI</button>
                      </div>
                    </div>
                    <div class="col-lg-4 col-sm-1"></div>
                </div>
                <?php echo form_close(); ?>
                <?php $this->load->model('jaringanmodel'); ?>
                <center>
                  <div class="tree">
                    <ul>
                      <li>
                        <?php echo $this->load->view('library/TreeUserBox2', $main_user,true); ?>
                        <ul class="line-2">
                          <li>
                            <?php 
                              $baris_2_kolom_1 = $this->jaringanmodel->userPosition(''.$main_user['userid'].'', '1');
                              echo $this->load->view('library/TreeUserBox2', $baris_2_kolom_1, true); 
                              ?>
                            <ul class="line-3">
                              <li>
                                <?php 
                                  $baris_3_kolom_1 = $this->jaringanmodel->userPosition(''.$baris_2_kolom_1['userid'].'', '1');
                                  echo $this->load->view('library/TreeUserBox2', $baris_3_kolom_1, true); 
                                  ?>
                                <ul class="line-4">
                                  <li>
                                    <?php 
                                      $baris_4_kolom_1 = $this->jaringanmodel->userPosition(''.$baris_3_kolom_1['userid'].'', '1');
                                      echo $this->load->view('library/TreeUserBox2', $baris_4_kolom_1, true); 
                                      ?> 
                                    <ul class="line-5">
                                      <li>
                                        <?php 
                                          $baris_5_kolom_1 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_1['userid'].'', '1');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_1, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_1 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_1['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_1, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_2 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_1['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_2, true); 
                                              ?>
                                          </li>
                                        </ul> 
                                      </li>
                                      <li>
                                        <?php 
                                          $baris_5_kolom_2 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_1['userid'].'', '2');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_2, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_3 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_2['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_3, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_4 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_2['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_4, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                    </ul>
                                  </li>
                                  <li>
                                    <?php 
                                      $baris_4_kolom_2 = $this->jaringanmodel->userPosition(''.$baris_3_kolom_1['userid'].'', '2');
                                      echo $this->load->view('library/TreeUserBox2', $baris_4_kolom_2, true); 
                                      ?>
                                    <ul class="line-5">
                                      <li>
                                        <?php 
                                          $baris_5_kolom_3 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_2['userid'].'', '1');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_3, true); 
                                          ?> 
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_5 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_3['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_5, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_6 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_3['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_6, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                      <li>
                                        <?php 
                                          $baris_5_kolom_4 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_2['userid'].'', '2');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_4, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_7 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_4['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_7, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_8 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_4['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_8, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                    </ul>
                                  </li>
                                </ul>
                              </li>
                              <li>
                                <?php 
                                  $baris_3_kolom_2 = $this->jaringanmodel->userPosition(''.$baris_2_kolom_1['userid'].'', '2');
                                  echo $this->load->view('library/TreeUserBox2', $baris_3_kolom_2, true); 
                                  ?> 
                                <ul class="line-4">
                                  <li>
                                    <?php 
                                      $baris_4_kolom_3 = $this->jaringanmodel->userPosition(''.$baris_3_kolom_2['userid'].'', '1');
                                      echo $this->load->view('library/TreeUserBox2', $baris_4_kolom_3, true); 
                                      ?> 
                                    <ul class="line-5">
                                      <li>
                                        <?php 
                                          $baris_5_kolom_5 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_3['userid'].'', '1');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_5, true); 
                                          ?> 
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_9 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_5['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_9, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_10 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_5['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_10, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                      <li>
                                        <?php 
                                          $baris_5_kolom_6 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_3['userid'].'', '2');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_6, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_11 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_6['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_11, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_12 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_6['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_12, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                    </ul>
                                  </li>
                                  <li>
                                    <?php 
                                      $baris_4_kolom_4 = $this->jaringanmodel->userPosition(''.$baris_3_kolom_2['userid'].'', '2');
                                      echo $this->load->view('library/TreeUserBox2', $baris_4_kolom_4, true); 
                                      ?> 
                                    <ul class="line-5">
                                      <li>
                                        <?php 
                                          $baris_5_kolom_7 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_4['userid'].'', '1');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_7, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_13 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_7['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_13, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_14 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_7['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_14, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                      <li>
                                        <?php 
                                          $baris_5_kolom_8 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_4['userid'].'', '2');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_8, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_15 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_8['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_15, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_16 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_8['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_16, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                    </ul>
                                  </li>
                                </ul>
                              </li>
                            </ul>
                          </li>
                          <li>
                            <?php 
                              $baris_2_kolom_2 = $this->jaringanmodel->userPosition(''.$main_user['userid'].'', '2');
                              echo $this->load->view('library/TreeUserBox2', $baris_2_kolom_2, true); 
                              ?> 
                            <ul class="line-3">
                              <li>
                                <?php 
                                  $baris_3_kolom_3 = $this->jaringanmodel->userPosition(''.$baris_2_kolom_2['userid'].'', '1');
                                  echo $this->load->view('library/TreeUserBox2', $baris_3_kolom_3, true); 
                                  ?>
                                <ul class="line-4">
                                  <li>
                                    <?php 
                                      $baris_4_kolom_5 = $this->jaringanmodel->userPosition(''.$baris_3_kolom_3['userid'].'', '1');
                                      echo $this->load->view('library/TreeUserBox2', $baris_4_kolom_5, true); 
                                      ?>
                                    <ul class="line-5">
                                      <li>
                                        <?php 
                                          $baris_5_kolom_9 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_5['userid'].'', '1');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_9, true); 
                                          ?> 
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_17 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_9['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_17, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_18 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_9['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_18, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                      <li>
                                        <?php 
                                          $baris_5_kolom_10 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_5['userid'].'', '2');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_10, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_19 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_10['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_19, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_20 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_10['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_20, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                    </ul>
                                  </li>
                                  <li>
                                    <?php 
                                      $baris_4_kolom_6 = $this->jaringanmodel->userPosition(''.$baris_3_kolom_3['userid'].'', '2');
                                      echo $this->load->view('library/TreeUserBox2', $baris_4_kolom_6, true); 
                                      ?>
                                    <ul class="line-5">
                                      <li>
                                        <?php 
                                          $baris_5_kolom_11 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_6['userid'].'', '1');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_11, true); 
                                          ?> 
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_21 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_11['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_21, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_22 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_11['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_22, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                      <li>
                                        <?php 
                                          $baris_5_kolom_12 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_6['userid'].'', '2');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_12, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_23 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_12['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_23, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_24 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_12['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_24, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                    </ul>
                                  </li>
                                </ul>
                              </li>
                              <li>
                                <?php 
                                  $baris_3_kolom_4 = $this->jaringanmodel->userPosition(''.$baris_2_kolom_2['userid'].'', '2');
                                  echo $this->load->view('library/TreeUserBox2', $baris_3_kolom_4, true); 
                                  ?>
                                <ul class="line-4">
                                  <li>
                                    <?php 
                                      $baris_4_kolom_7 = $this->jaringanmodel->userPosition(''.$baris_3_kolom_4['userid'].'', '1');
                                      echo $this->load->view('library/TreeUserBox2', $baris_4_kolom_7, true); 
                                      ?>
                                    <ul class="line-5">
                                      <li>
                                        <?php 
                                          $baris_5_kolom_13 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_7['userid'].'', '1');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_13, true); 
                                          ?> 
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_25 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_13['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_25, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_26 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_13['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_26, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                      <li>
                                        <?php 
                                          $baris_5_kolom_14 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_7['userid'].'', '2');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_14, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_27 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_14['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_27, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_28 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_14['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_28, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                    </ul>
                                  </li>
                                  <li>
                                    <?php 
                                      $baris_4_kolom_8 = $this->jaringanmodel->userPosition(''.$baris_3_kolom_4['userid'].'', '2');
                                      echo $this->load->view('library/TreeUserBox2', $baris_4_kolom_8, true); 
                                      ?>
                                    <ul class="line-5">
                                      <li>
                                        <?php 
                                          $baris_5_kolom_15 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_8['userid'].'', '1');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_15, true); 
                                          ?> 
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_29 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_15['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_29, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_30 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_15['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_30, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                      <li>
                                        <?php 
                                          $baris_5_kolom_16 = $this->jaringanmodel->userPosition(''.$baris_4_kolom_8['userid'].'', '2');
                                          echo $this->load->view('library/TreeUserBox2', $baris_5_kolom_16, true); 
                                          ?>
                                        <ul class="line-6">
                                          <li>
                                            <?php 
                                              $baris_6_kolom_31 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_16['userid'].'', '1');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_31, true); 
                                              ?> 
                                          </li>
                                          <li>
                                            <?php 
                                              $baris_6_kolom_32 = $this->jaringanmodel->userPosition(''.$baris_5_kolom_16['userid'].'', '2');
                                              echo $this->load->view('library/TreeUserBox2', $baris_6_kolom_32, true); 
                                              ?>
                                          </li>
                                        </ul>
                                      </li>
                                    </ul>
                                  </li>
                                </ul>
                              </li>
                            </ul>
                          </li>
                        </ul>
                      </li>
                    </ul>
                  </div>
                </center>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>