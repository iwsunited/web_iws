
  <style type="text/css">
    /* Take care of image borders and formatting, client hacks */
    img { max-width: 600px; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic;}
    a img { border: none; }
    table { border-collapse: collapse !important;}
    #outlook a { padding:0; }
    .ReadMsgBody { width: 100%; }
    .ExternalClass { width: 100%; }
    .backgroundTable { margin: 0 auto; padding: 0; width: 100% !important; }
    table td { border-collapse: collapse; }
    .ExternalClass * { line-height: 115%; }
    .container-for-gmail-android { min-width: 600px; }


    /* General styling */
    * {
      font-family: Helvetica, Arial, sans-serif;
    }

    body {
      -webkit-font-smoothing: antialiased;
      -webkit-text-size-adjust: none;
      width: 100% !important;
      margin: 0 !important;
      height: 100%;
      color: #676767;
    }

    td {
      font-family: Helvetica, Arial, sans-serif;
      font-size: 14px;
      color: #777777;
      text-align: center;
      line-height: 21px;
    }

    a {
      color: #676767;
      text-decoration: none !important;
    }

    .pull-left {
      text-align: left;
    }

    .pull-right {
      text-align: right;
    }

    .header-lg,
    .header-md,
    .header-sm {
      font-size: 32px;
      font-weight: 700;
      line-height: normal;
      padding: 35px 0 0;
      color: #4d4d4d;
    }

    .header-md {
      font-size: 24px;
    }

    .header-sm {
      padding: 5px 0;
      font-size: 18px;
      line-height: 1.3;
    }

    .content-padding {
      padding: 20px 0 5px;
    }

    .mobile-header-padding-right {
      width: 290px;
      text-align: right;
      padding-left: 10px;
    }

    .mobile-header-padding-left {
      width: 290px;
      text-align: left;
      padding-left: 10px;
    }

    .free-text {
      width: 100% !important;
      padding: 10px 60px 0px;
    }

    .button {
      padding: 30px 0;
    }

    .mini-block {
      border: 1px solid #e5e5e5;
      border-radius: 5px;
      background-color: #ffffff;
      padding: 12px 15px 15px;
      text-align: left;
      width: 253px;
    }

    .mini-container-left {
      width: 278px;
      padding: 10px 0 10px 15px;
    }

    .mini-container-right {
      width: 278px;
      padding: 10px 14px 10px 15px;
    }

    .product {
      text-align: left;
      vertical-align: top;
      width: 175px;
    }

    .total-space {
      padding-bottom: 8px;
      display: inline-block;
    }

    .item-table {
      padding: 50px 20px;
      width: 560px;
    }

    .item {
      width: 300px;
    }

    .mobile-hide-img {
      text-align: left;
      width: 125px;
    }

    .mobile-hide-img img {
      border: 1px solid #e6e6e6;
      border-radius: 4px;
    }

    .title-dark {
      text-align: left;
      border-bottom: 1px solid #cccccc;
      color: #4d4d4d;
      font-weight: 700;
      padding-bottom: 5px;
    }

    .item-col {
      padding-top: 20px;
      text-align: left;
      vertical-align: top;
    }

    .force-width-gmail {
      min-width:600px;
      height: 0px !important;
      line-height: 1px !important;
      font-size: 1px !important;
    }

  
    @media screen {
      /* Thanks Outlook 2013! */
      * {
        font-family: 'Oxygen', 'Helvetica Neue', 'Arial', 'sans-serif' !important;
      }
    }
  </style>

  <style type="text/css" media="only screen and (max-width: 480px)">
    /* Mobile styles */
    @media only screen and (max-width: 480px) {

      table[class*="container-for-gmail-android"] {
        min-width: 290px !important;
        width: 100% !important;
      }

      img[class="force-width-gmail"] {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
      }

      table[class="w320"] {
        width: 320px !important;
      }

      td[class*="mobile-header-padding-left"] {
        width: 160px !important;
        padding-left: 0 !important;
      }

      td[class*="mobile-header-padding-right"] {
        width: 160px !important;
        padding-right: 0 !important;
      }

      td[class="header-lg"] {
        font-size: 24px !important;
        padding-bottom: 5px !important;
      }

      td[class="content-padding"] {
        padding: 5px 0 5px !important;
      }

       td[class="button"] {
        padding: 5px 5px 30px !important;
      }

      td[class*="free-text"] {
        padding: 10px 18px 30px !important;
      }

      td[class~="mobile-hide-img"] {
        display: none !important;
        height: 0 !important;
        width: 0 !important;
        line-height: 0 !important;
      }

      td[class~="item"] {
        width: 140px !important;
        vertical-align: top !important;
      }

      td[class~="quantity"] {
        width: 50px !important;
      }

      td[class~="price"] {
        width: 90px !important;
      }

      td[class="item-table"] {
        padding: 30px 20px !important;
      }

      td[class="mini-container-left"],
      td[class="mini-container-right"] {
        padding: 0 15px 15px !important;
        display: block !important;
        width: 290px !important;
      }

    }
  </style>

  <center>
    <table cellpadding="0" cellspacing="0" width="600" class="w320">
      <tr>
        <td class="header-lg" style="font-size: 25px">
          INVOICE PEMBELIAN PRODUK <?= strtoupper(CNF_PT_NAME) ?>!
        </td>
      </tr>
      <tr>
        <td class="free-text">
          Berikut kami lampirkan invoice pembelian Anda <br>
          <br>
          
        </td>
      </tr>
        <tr>
          <td class="item-table">
            <table cellspacing="0" cellpadding="0" width="100%">
              <tr>
                <td class="title-dark" width="300">
                   Item
                </td>
                <td class="title-dark" width="163">
                  Qty
                </td>
                <td class="title-dark" width="97">
                  Total
                </td>
              </tr>
              <?php 
                $sub_total = 0;
                foreach (json_decode($shop_cart) as $item) {
                  $sub_total += $item->subtotal;
                  ?>
                    <tr>
                      <td class="item-col item">
                        <table cellspacing="0" cellpadding="0" width="100%">
                          <tr>
                            <td class="mobile-hide-img">
                              <a href=""><img width="110" height="92" src="https://member.iwsunited.co.id/assets/uploads/produk/<?=$item->options->image?>" alt="item1"></a>
                            </td>
                            <td class="product">
                              <span style="color: #4d4d4d; font-weight:bold;"><?=$item->name?></span> <br />
                            </td>
                          </tr>
                        </table>
                      </td>
                      <td class="item-col quantity" style="text-align: center">
                        <?=$item->qty?>
                      </td>
                      <td class="item-col">
                        <?=uang($item->price)?>
                      </td>
                    </tr>
                  <?php
                }
              ?>
              
              <tr>
                <td class="item-col item mobile-row-padding"></td>
                <td class="item-col quantity"></td>
                <td class="item-col price"></td>
              </tr>

              <tr>
                <td class="item-col item">
                  <?php if($shop_ship_mode == 'kirim'){ ?>
                    <span class="total-space" style="font-weight: bold; color: #4d4d4d">Produk</span> <br />
                    <span class="total-space" style="font-weight: bold; color: #4d4d4d"><?=$shop_shipping['ongkir_by']?> - <?=$shop_shipping['ongkir_mode']?></span> <br /><span class="total-space" style="font-weight:300; color: #4d4d4d"><?=$shop_shipping['ongkir_alamat']?></span> <br />
                  <?php } ?>
                </td>
                <td class="item-col quantity" style="text-align:right; padding-right: 10px; border-top: 1px solid #cccccc;">
                  <?php if($shop_ship_mode == 'kirim'){ ?>
                    <span class="total-space">Subtotal</span> <br />
                    <span class="total-space">Shipping</span> <br />
                  <?php } ?>
                  <span class="total-space" style="font-weight: bold; color: #4d4d4d">Total</span>
                </td>
                <td class="item-col price" style="text-align: right; border-top: 1px solid #cccccc;">
                  <?php if($shop_ship_mode == 'kirim'){ 
                    $sub_total = $sub_total+$shop_shipping['ongkir_harga'];
                    ?>
                    <span class="total-space"><?=uang($sub_total)?></span> <br />
                    <span class="total-space" ><?=uang($shop_shipping['ongkir_harga'])?></span>  <br />
                  <?php } ?>
                  <span class="total-space" style="font-weight:bold; color: #4d4d4d"><?=uang($sub_total)?></span>
                </td>
              </tr>  
            </table>
          </td>
        </tr>
    </table>
  </center>