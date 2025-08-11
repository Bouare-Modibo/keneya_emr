<!DOCTYPE html>
<html>
<head>
    <title>EMR Receipt</title>
    <style>
       #invoice-POS{
            box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5);
            padding:2mm;
            margin: 0 auto;
            width: 72mm;
            background: #FFF;

            h1{
                font-size: 1.5em;
                color: #222;
            }
            h2{font-size: .9em;}
            h3{
                font-size: 1.2em;
                font-weight: 300;
                line-height: 2em;
            }
            p{
                font-size: 12px;
                color: #000000;
                line-height: 1.2em;
            }
            
            #top, #mid,#bot{ /* Targets all id with 'col-' */
                border-bottom: 1px solid #EEE;
            }

            
            #mid{min-height: 80px;} 
            #bot{ min-height: 50px;}


            .info{
                display: block;
                /* float:left; */
                margin-left: 0;
            }
            .title{
                float: right;
            }
            .title p{text-align: right;} 
            table{
                width: 100%;
                font-size: 22px;
                border-collapse: collapse;
            }
            td{
                padding: 5px 0 5px 15px;
                border: 1px solid #EEE
            }
            .tabletitle{
            /* padding: 5px; */
                font-size: 12px;
                background: #EEE;
            }
            .service{border-bottom: 1px solid #EEE;}
            .item{width: 24mm;}
            .itemtext{font-size: .5em;}

            #legalcopy{
                margin-top: 5mm;
            }            
        }
    </style>
</head>
<body>
    <div id="invoice-POS">
    
        <center id="top">
          <div class="info"> 
            <h2>Reçu de Paiement</h2>
          </div><!--End Info-->
        </center><!--End InvoiceTop-->
        
        <div id="mid">
          <div class="info">
            <p>Numéro de reçu: MB23/{{ $bill_id }}</p>
            <p>Patient: {{ $patient->fname }} {{ $patient->lname }}</p>
            <p>ID: {{ $patient->patient_no }}</p>
            <p>Imprimé par: {{ $current_user }}</p>
            <p>Date: {{ $todayDateTime }}</p>
          </div>
        </div><!--End Invoice Mid-->
        
        <div id="bot">
    
            <div id="table">
                <table>
                    <tr class="tabletitle">
                        <td class="item"><h2>Service/Article</h2></td>
                        <td class="Hours"><h2>Quantité</h2></td>
                        <td class="Rate"><h2>Prix unitaire</h2></td>
                    </tr>

                    <tr class="service">
                        <td class="tableitem"><p class="itemtext">{{ $service->name }}</p></td>
                        <td class="tableitem"><p class="itemtext">1</p></td>
                        <td class="tableitem">
                            @if($patient->payment_method == 'Liquide')
                                <p class="itemtext">{{ $service->price }} CFA</p>
                            @else
                                <p class="itemtext">{{ $service->insurance }} CFA</p>
                            @endif
                        </td>
                    </tr>


                    <tr class="tabletitle">
                        <td></td>
                        <td class="Rate"><h2>Total</h2></td>
                        <td class="payment">
                            
                            @if($patient->payment_method == 'Liquide')
                                <p class="itemtext"><h2>{{ $service->price }} CFA</h2></p>
                            @else
                                <p class="itemtext"><h2>{{ $service->insurance }} CFA</h2></p>
                            @endif
                        </td>
                    </tr>

                </table>
            </div><!--End Table-->

            <div id="legalcopy">
                <p class="legal" style="text-align: center; color: #0074d9;"><strong>SmartCode Software</strong><br>Tel: +223 74-26-45-15</p>
            </div>

        </div><!--End InvoiceBot-->
      </div><!--End Invoice-->
</body>
</html>
