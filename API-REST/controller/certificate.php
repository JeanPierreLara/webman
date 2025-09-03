<?php

require_once('libs/pdf/mpdf.php');
require 'NumeroALetras.php';
$numero_a_letras= new NumeroALetras();

$dataJson = $_GET["data"];
$obj = json_decode($dataJson);

$id = strtoupper($obj->{'id'});
$name = strtoupper($obj->{'name'});
$documentNumber = $obj->{'documentNumber'};
$spouse = strtoupper($obj->{'spouse'});
$spouseDocumentNumber = $obj->{'spouseDocumentNumber'};
$address = $obj->{'address'};
$quotas = $obj->{'quotas'};
$quotaAmount = $obj->{'quotaAmount'};
$documentCode = $obj->{'documentCode'};
$date = $obj->{'date'};
$amount = $obj->{'amount'};
$isSign = $obj->{'isSign'};
$decimalMonto = (round(($amount - floor($amount)), 2)*100);
$decimalQuotaAmount = (round(($quotaAmount - floor($quotaAmount)), 2)*100);
$hasSpouse =  $spouse != null ?' y su cónyuge <b>'.$spouse.'</b> identificada con DNI N° '.$spouseDocumentNumber : '';
$isSociety =  $spouse != null ? 'La sociedad conyugal conformada por ' : '';

function getMonthString($month){
    $monthString = "";
    $month = $month+"";
    switch($month) { 
        case "01":
            $monthString = "Enero";
        break; 

       case  "02":
            $monthString = "Febrero";
        break; 

        case "03":
            $monthString = "Marzo";
        break; 

        case "04":
            $monthString = "Abril";
        break; 

        case "05":
            $monthString = "Mayo";
        break; 

        case "06":
            $monthString = "Junio";
        break; 

        case "07":
            $monthString = "Julio";
        break; 

        case "08":
            $monthString = "Agosto";
        break; 

        case "09":
            $monthString = "Septiembre";
        break; 

        case "10":
            $monthString = "Octubre";
        break; 

        case "11":
            $monthString = "Noviembre";
        break; 

        case "12":
            $monthString = "Diciembre";
        break; 
    }

    return $monthString;
}

$html='
    <div style="width:100%;height:100%;border-top: 7px solid #000;border-bottom: 7px solid #000;color: #535250 !important;">
        
        <div style="margin-top:20px;">
            <h1 style="text-align:center;font-size: 26px;margin:0px;">CERTIFICADO DE PARTICIPACIÓN</h1>
            <h2 style="text-align:center;font-size: 20px;margin:0px;">Nro. '.str_pad($id, 4, '0', STR_PAD_LEFT).'-'.substr($date,0,4).'</h2>
            <h2 style="text-align:center;font-size: 20px;margin:0px;margin-top:15px;">FONDO QUBIT CAPITAL GOLD FUND I</h2>
            <h2 style="text-align:center;font-size: 20px;margin:0px;">Fondo de Inversión Privado</h3>
        </div>

        <div style="font-size:14px;font-weight:100;text-align:justify !important;margin-top:10px;">
            <p><b>QUBIT CAPITAL S.A.</b>, inscrita en la partida Nº 14960132 del Registro de Personas Jurídicas de Lima a cargo de la SUNARP, certifica que:</p>

            <p>
                '.$isSociety.'<b>'.$name.'</b> identificado(a) con DNI Nº '.$documentNumber.' '.$hasSpouse.', (el Partícipe), es titular de '.$quotas.' Cuotas de Participación del <b>FONDO QUBIT CAPITAL GOLD FUND I, FONDO DE INVERSION PRIVADO</b> (el <b>FONDO</b>), administrado por <b>QUBIT CAPITAL S.A.</b> El valor unitario a la fecha de suscripción y pago de las Cuotas de Participación adquiridas es de US$ '.$quotaAmount.' ('.$numero_a_letras->convertir(floor($quotaAmount),'DOLARES','').' '.floor($decimalQuotaAmount).'/100 dólares de los Estados Unidos de América) por Cuota de Participación, siendo el monto suscrito y pagado equivalente a US$ '.$amount.' ('.$numero_a_letras->convertir(floor($amount),'DOLARES','').' '.floor($decimalMonto).'/100 dólares de los Estados Unidos de América). El <b>FONDO</b> no se encuentra inscrito en el Registro Público del Mercado de Valores de la Superintendencia del Mercado de Valores, SMV (antes Comisión Nacional Supervisora de Empresas y Valores, CONASEV).
            </p>

            <p>
                La duración del Fondo es de cinco (05) años, contados desde el inicio de sus operaciones. Todas las Cuotas de Participación del Fondo son de una misma clase y ofrecen los mismos derechos políticos y económicos a sus Partícipes. El valor nominal de la cuota de participación del Fondo es de US$ 1,000.00 (un mil y 00/100 dólares de los Estados Unidos de América).
            </p>

            <p>
                La participación del Partícipe se encuentra normada por el Reglamento de Participación del <b>FONDO QUBIT CAPITAL GOLD FUND I, FONDO DE INVERSION PRIVADO,</b> así como las normas aplicables vigentes, para fondos de inversión colocados por oferta privada.
            </p>
        </div>

        <div style="font-size:14px;font-weight:100;">
            <p style="text-align:center;">Miraflores, '.substr($date,8, 10).' de '.getMonthString(substr($date,5, 2)).' de '.substr($date,0, 4).'</p>
        </div>

        <div style="font-size:16px;font-weight:100;text-align:left !important;margin-left:40px;">
            <img  style="width: 150px;margin-left:20px;" src="../../assets/galeria/firma-sergio.png">
            <p style="margin:0px;margin-top:-20px;">_________________________</p>
            <p style="margin:0px;margin-left:30px;margin-top:10px;"><b>Sergio Rubini Castro</b></p>
            <p style="margin:0px;margin-left:46px;">Gerente General</p>
        </div>
        
    </div>


';
ob_clean(); // cleaning the buffer before Output()
$mpdf=new mPDF('c', 'A4-L'); 
$mpdf->WriteHTML($html);
$mpdf->Output();

?>