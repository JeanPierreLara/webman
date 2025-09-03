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
$isSeparationProperties = $obj->{'isSeparationProperties'};

///////////////////////////////////////

$decimalMonto = (round(($amount - floor($amount)), 2)*100);
$decimalQuotaAmount = (round(($quotaAmount - floor($quotaAmount)), 2)*100);
$hasSpouse =  $spouse != "" ? ' y su cónyuge <b>'.$spouse.'</b> identificado(a) con DNI N° '.$spouseDocumentNumber : '' ;
$hasSpouse = $isSeparationProperties == true ?  'casado(a) actualmente bajo el régimen de separación de patrimonios, con <b>'.$spouse. '</b> identificado(a) con DNI N° '.$spouseDocumentNumber : $hasSpouse;
$isSociety =  $isSeparationProperties == false ? $spouse != "" ? 'la sociedad conyugal conformada por ' : '' : '';

$optionSignSpouse = $spouse != "" ? '<div style="width: 100%;text-align:justify;margin-top:30px;">
<p style="font-size:14px;margin:0px;">'.$signSpouse.'</p>
<h5 style="font-size:14px;margin:0px;">_______________________________________</h5>
<h5 style="font-size:14px;margin:0px;">EL PARTÍCIPE</h5>
<h5 style="font-size:14px;margin:0px;">'.$spouse.'</h5>
<p style="margin:0px;"><b style="font-size:14px;margin:0px;">DNI N°</b> '.$spouseDocumentNumber.'</p>
</div>' : '';

$adressPreAnnounced = $spouse != "" ? 'con domicilio real común en '.$address : 'con domicilio en '.$address; 

$signInvestor = "";
$signSpouse = "";
if($isSign == true){
    $signInvestor = $name;
    $signSpouse = $spouse;
}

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
    <div style="float: right; width: 100%;">
        <div style="margin-top:5px;float:right;margin-bottom: 0px;padding:5px;font-size:11px !important;text-align:right;">
                <p style="margin-top:2px;margin-bottom: 2px;">Contrato QUBIT Nro. '.str_pad($id, 4, '0', STR_PAD_LEFT).'-'.substr($date,0,4).'</p>
                <p style="margin-top:2px;margin-bottom: 2px;"> FONDO QUBIT CAPITAL GOLD FUND I, FONDO DE INVERSION PRIVADO</p>
                <p style="margin-top:2px;margin-bottom: 2px;"> Certificado de Participación Nro. '.str_pad($id, 4, '0', STR_PAD_LEFT).'-'.substr($date,0,4).'</p>
        </div>
    </div>

    <div style="float: center; width: 100%;text-align: center;padding: 30px 60px;">
        <h4 style="text-decoration: underline;margin-top:10px;margin-bottom:0px;">CONTRATO PRIVADO DE SUSCRIPCION DE CUOTAS DE PARTICIPACION DE FONDO QUBIT CAPITAL GOLD FUND I FONDO DE INVERSION PRIVADO</h4>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            Conste por el presente documento el Contrato de Suscripción de Cuotas de Participación del <b>FONDO QUBIT CAPITAL GOLD FUND I, FONDO DE INVERSION PRIVADO</b> (en adelante el "Contrato"), que celebran, de una Parte, <b>QUBIT CAPITAL S.A.</b>, identificada con RUC Nº 20609410206, con domicilio en Av. Malecón de La Reserva Nro. 505, oficina 1201, distrito de Miraflores, provincia y departamento de Lima, debidamente representada por su Gerente General, Sr. <b>SERGIO RUBINI CASTRO</b>, identificado con DNI N° 42218281 y por su Director Sr. <b>HERNÁN GUTIÉRREZ ORTIZ</b> identificado con DNI N°42253109, según facultades inscritas en la Partida Electrónica Nº 14960132 del Registro de Personas Jurídicas de Lima,  a quien en adelante se le denominará QUBIT, en nombre y representación del <b>FONDO QUBIT CAPITAL GOLD FUND I, FONDO DE INVERSION PRIVADO</b>, identificado con RUC Nº 20609483289 (en adelante el FONDO); y, de la otra parte, '.$isSociety.' <b>'.$name.'</b> identificado(a) con DNI Nº '.$documentNumber.''.$hasSpouse.', '.$adressPreAnnounced.', (en adelante <b>"EL INVERSIONISTA"</b>); en los términos contenidos en las siguientes cláusulas:
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">PRIMERA:</span> QUBIT</b> es una sociedad anónima dedicada a la gestión de fondos privados de inversión constituida por Escritura Pública de fecha 12 de abril de 2022, otorgada ante Notario Público de Lima, Dr. Aldo Espinoza Oré, encontrándose inscrita en la Partida Nº 14960132 del Registro de Personas Jurídicas de Lima. <b>QUBIT</b> gestiona el fonde de inversión privado, con cuotas que no están inscritas en el registro a cargo de la Superintendencia del Mercado de Valores (SMV), denominado <b>FONDO QUBIT CAPITAL GOLD FUND I, FONDO DE INVERSION PRIVADO</b> (en adelante el <b>FONDO</b>), el cual se encuentra regulado por su reglamento de participación, el mismo que forma parte del presente Contrato como “Anexo 1” (en adelante el Reglamento de Participación). El <b>FONDO</b> ni <b>QUBIT</b> se encuentran supervisados por la SMV. 
        </p>
    </div>


    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">SEGUNDA:</span></b> El presente Contrato tiene por objeto establecer los términos bajo los cuales <b>EL INVERSIONISTA</b> suscribirá y pagará las Cuotas de Participación del <b>FONDO</b> y por lo tanto adquirirá la condición de Partícipe.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">TERCERA:</span> EL INVERSIONISTA</b> declara conocer que el monto mínimo de inversión en el <b>FONDO</b> es la suma de US$ 10000 (DIEZ MIL Y 00/100 dólares de los Estados Unidos de América).
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">CUARTA:</span> EL INVERSIONISTA</b>, en mérito al presente Contrato, suscribe '.$quotas.' Cuotas de Participación del <b>FONDO</b>, pagando por cada una de ellas la suma de US$ '.$quotaAmount.' ('.$numero_a_letras->convertir(floor($quotaAmount),'DOLARES','').' '.floor($decimalQuotaAmount).'/100 dólares de los Estados Unidos de América), que es el valor de una Cuota de Participación a la fecha de firma del presente Contrato, lo que hace un total a desembolsar por <b>EL INVERSIONISTA</b>, a favor del <b>FONDO</b>, de <b>US$ '.$amount.' ('.$numero_a_letras->convertir(floor($amount),'DOLARES','').' '.floor($decimalMonto).'/100 dólares de los Estados Unidos de América)</b>. El pago de las Cuotas de Participación del <b>FONDO</b> deberá realizarse en forma simultánea con la suscripción del presente Contrato. Las Cuotas de Participación estarán representadas en un Certificado de Participación.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">QUINTA:</span> EL INVERSIONISTA</b> declara conocer que la rentabilidad del <b>FONDO</b> dependerá exclusivamente del resultado de las inversiones del <b>FONDO</b>, las cuales se encuentran sujetas a riesgo, por lo que ni QUBIT ni el <b>FONDO</b> aseguran tasa, margen, índice o valor de rentabilidad alguna. El pago de la rentabilidad que pudiera generar el <b>FONDO</b> se realizará en base a las Cuotas de Participación suscritas y pagadas por <b>EL INVERSIONISTA</b>, en la forma y oportunidad establecida en el Reglamento de Participación, y mediante depósito o transferencia bancaria a la cuenta que <b>EL INVERSIONISTA</b> indique.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">SEXTA:</span> EL INVERSIONISTA</b>, deja expresa constancia de lo siguiente:
        </p>
        <ol>
            <li>Su decisión de suscribir y pagar las Cuotas de Participación del <b>FONDO</b> y por lo tanto, de convertirse en Partícipe, sujetándose a las disposiciones del Reglamento de Participación del <b>FONDO</b> y este Contrato.</li>
            <li>Ha recibido una copia del Reglamento de Participación del <b>FONDO</b>, y ha sido adecuadamente informado acerca de los objetivos, políticas, plan de inversión, operatividad, gastos y manejo administrativo del <b>FONDO</b>.</li>
            <li>Conoce y comprende los riesgos a que se encuentran sujetas las inversiones que realizará el <b>FONDO</b>.</li>
            <li>Conoce y acepta que el <b>FONDO</b> no se encuentra inscrito en el Registro Público del Mercado de Valores de la SMV, toda vez que la colocación de las Cuotas de Participación se realizará por oferta privada, y que por lo tanto el <b>FONDO</b>, ni sus partícipes contarán con la protección de las normas del mercado de valores peruano.</li>
            <li>Conoce y acepta que <b>QUBIT</b> es el administrador del <b>FONDO</b> y como tal percibirá la contraprestación establecida en el Reglamento de Participación, la cual declaran conocer y aceptar.</li>
        </ol>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">SÉTIMA:</span></b> Por su parte QUBIT se encuentra obligado a lo siguiente:
        </p>
        <ol>
            <li>Invertir los recursos del <b>FONDO</b>, a nombre y por cuenta de éste, de conformidad con lo dispuesto en el Reglamento de Participación del <b>FONDO</b>.</li>
            <li>Dar a conocer a los Partícipes el estado de las inversiones del <b>FONDO</b>.</li>
            <li>Supervisar que todas las actividades que efectúe el <b>FONDO</b> respeten las leyes vigentes que resulten de aplicación a los fondos colocados por oferta privada.</li>
            <li>Representar al <b>FONDO</b> ante todo tipo de autoridades, sean éstas públicas o privadas.</li>
            <li>Llevar y actualizar los libros del <b>FONDO</b>.</li>
            <li>Las demás obligaciones establecidas en el Reglamento de Participación del <b>FONDO</b>.</li>
        </ol>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">OCTAVA:</span> EL INVERSIONISTA</b> deberá realizar los aportes en la cuenta abierta a nombre del <b>FONDO</b> Nro. 2003004188893 con el CCI  00320000300418889331 en dólares en el banco Interbank y de acuerdo con lo dispuesto en su Reglamento de Participación. <b>EN NINGÚN CASO EL INVERSIONISTA ENTREGARÁ DINERO EN EFECTIVO AL FONDO, A QUBIT O CUALQUIER OTRA PERSONA RELACIONADA A QUBIT</b>.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">NOVENA:</span></b> Todo aquello que no se haya estipulado expresamente en el presente Contrato en relación a los derechos, obligaciones y responsabilidades del <b>FONDO</b>, de <b>EL INVERSIONISTA (PARTÍCIPE)</b> y de <b>QUBIT</b>, se regirá por lo dispuesto en el Reglamento de Participación del <b>FONDO</b>, la Ley de Títulos Valores, Ley 27287 y la Ley General de Sociedades, Ley 26887, sus normas modificatorias, ampliatorias y sustitutorias, y las demás normas que se dicten sobre la materia y que sean aplicables a los fondos de inversión colocados por oferta privada.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">DÉCIMA:</span></b> Cualquier disposición, estipulación o acuerdo de este Contrato que sea o pudiera convertirse en prohibida, inválida, ineficaz o inejecutable en cualquier jurisdicción, carecerá de validez para la referida jurisdicción sólo en lo que se refiere a tal disposición, estipulación o acuerdo en la jurisdicción correspondiente, sin invalidar las disposiciones restantes de este Contrato, o afectar la validez, eficacia o ejecutabilidad de dicha disposición, estipulación o acuerdo en cualquier otra jurisdicción.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">DÉCIMO PRIMERA:</span></b> El presente Contrato contiene todos los acuerdos y estipulaciones a los que han arribado las Partes y reemplaza y prevalece sobre cualquier negociación, oferta, acuerdo, entendimiento, contrato o convenio que las partes hayan sostenido, cursado o pactado según sea el caso, con anterioridad a la fecha de celebración de este documento.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">DÉCIMO SEGUNDA:</span></b> El presente Contrato entrará en vigor desde el momento en que <b>EL INVERSIONISTA</b> adquiera la condición de Partícipe con el pago de las Cuotas de Participación, conforme a lo dispuesto en el Reglamento de Participación del <b>FONDO</b>. La adquisición de la calidad de Partícipe del FONDO presupone la sujeción de <b>EL INVERSIONISTA</b> a las condiciones señaladas en el presente Contrato, el Reglamento de Participación del <b>FONDO</b> y las normas que regulan los fondos de inversión colocados por oferta privada.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
        El presente Contrato quedará sin efecto a partir del momento en que <b>EL INVERSIONISTA</b> transfieran a una tercera o terceras personas todas las Cuotas de Participación que mantengan en el <b>FONDO</b>, ejerzan su derecho de separación de este o cuando sus Cuotas de Participación sean redimidas al vencimiento del plazo de vigencia del <b>FONDO</b>.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">DÉCIMO TERCERA:</span></b> Cualquier controversia que pudiera suscitarse entre <b>QUBIT</b> y <b>EL INVERSIONISTA</b> por causa de la celebración, interpretación o ejecución del presente Contrato, incluyendo aquellas relativa a su posible nulidad, que no pueda ser resuelta por éstas directamente en forma amigable, será sometida a un arbitraje de derecho de acuerdo con lo estipulado en el reglamento de participación del <b>FONDO</b>.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">DÉCIMO CUARTA:</span></b> <b>EL INVERSIONISTA</b> declara bajo juramento que los fondos y dinero que ha depositado en las cuentas del <b>FONDO</b> provienen de actividades lícitas, y que no son generadas por actividades prohibidas, fraudulentas o ilícitas, conforme a lo establecido en las Normas para la Prevención del Lavado de Activos y Financiamiento del Terrorismo. Asimismo, <b>EL INVERSIONISTA</b> declara conocer y entender la normativa sobre prevención del lavado de activos y financiamiento del terrorismo.
        </p>
    </div>

    <div style="width: 100%;text-align: justify;">
        <p style="font-size:14px">
            <b><span style="text-decoration: underline;">DÉCIMO QUINTA:</span></b> Las Partes establecen que para la suscripción de este contrato, podrá utilizarse firma manuscrita, firma digital o firma con certificado digital de las Partes, quienes reconocen que la firma digital o firma con certificado digital  tiene la misma validez y eficacia jurídica que una firma manuscrita, conforme a lo establecido en la Ley N° 27269 – Ley de Firmas y Certificados Digitales y su reglamento, aprobado por el Decreto Supremo N° 052-2008-PCM, que regulan la firma electrónica y la Ley N° 27287 – Ley de Títulos Valores.
            <br/><br/> En fe de lo cual se celebra y suscribe el presente Contrato, en dos ejemplares de igual tenor y valor, a los  '.substr($date,8, 10).' días del mes de '.getMonthString(substr($date,5, 2)).' de '.substr($date,0, 4).'.            
        </p>
    </div>

    <br/>
    <br/>
    <br/>
    <br/>

    <div style="width: 100%;text-align: justify;">
        <h5 style="font-size:14px;margin:0px;margin-bottom:20px;">QUBIT CAPITAL S.A.</h5>
        <img  style="width: 150px;margin-left:20px;" src="../../assets/galeria/firma-sergio.png">
        <h5 style="font-size:14px;margin:0px;margin-top:-20px;">_______________________________________</h5>
        <h5 style="font-size:14px;margin:0px;">SERGIO RUBINI CASTRO</h5>
        <h5 style="font-size:14px;margin:0px;">Gerente General</h5>
        <p style="margin:0px;"><b style="font-size:14px;margin:0px;">DNI N°</b> 42218281</p>
    </div>

    <div style="width: 100%;text-align:justify;margin-top:10px">
        <img  style="width: 150px;margin-left:20px;" src="../../assets/galeria/firma-hernan.jpeg">
        <h5 style="font-size:14px;margin:0px;margin-top:-20px;">_______________________________________</h5>
        <h5 style="font-size:14px;margin:0px;">HERNAN GUTIÉRREZ ORTIZ</h5>
        <h5 style="font-size:14px;margin:0px;">Director</h5>
        <p style="margin:0px;"><b style="font-size:14px;margin:0px;">DNI N°</b> 42253109</p>
    </div>

    <div style="width: 100%;text-align:justify;margin-top:50px;">
        <p style="font-size:14px;margin:0px;">'.$signInvestor.'</p>
        <h5 style="font-size:14px;margin:0px;">_______________________________________</h5>
        <h5 style="font-size:14px;margin:0px;">EL PARTÍCIPE</h5>
        <h5 style="font-size:14px;margin:0px;">'.$name.'</h5>
        <p style="margin:0px;"><b style="font-size:14px;margin:0px;">DNI N°</b> '.$documentNumber.'</p>
    </div>

    
    '.$optionSignSpouse.'

';
ob_clean(); // cleaning the buffer before Output()
$mpdf=new mPDF(); 
$mpdf->WriteHTML($html);
$mpdf->Output();

?>