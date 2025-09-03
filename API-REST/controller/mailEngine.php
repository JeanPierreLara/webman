<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-Requested-With, Content-Type, Accept, Origin");
header('Content-type: application/json; charset=utf-8');

require_once "../model/Response.php";
$response = new Response();

$baseUrl = "https://qubit-intranet.web.app/";
$from = 'qubit-capital@imbamanager.com';
$fromName = "Qubit Capital Group";
$adminEmail = "qubit-capital@imbamanager.com";

switch($_GET["op"]){

  case "sendResetPassword":

    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);

    $to = $data['to'];
    $toName = $data['toName'];
    $path = $data['path'];
    $userId = $data['userId'];

    $subject = "Solicitud cambio de contraseña"; 

    $htmlContent = ' 
        <html> 
        <head> 
            <title>Qubit Capital</title> 
        </head> 
        <body style="background-color: #FFF;"> 
            <div style="background-color: #066EA6; padding: 10px 40px;">
                <div style="background-image: url(https://qubit.imbamanager.com/assets/galeria/logo.png); width: 100px; height: 100px;background-size: cover;"></div>
            </div>

            <div style="background-color: #F6F6F6; margin: 20px; width: 96%; display: flex;">
                <div style="background-color: #F6F6F6; margin: auto;">
                    <div style="display: flex; flex-direction: row; padding: 30px;">
                        <div style="background-image: url(https://qubit.imbamanager.com/assets/galeria/block-icon.png); width: 100px; height: 120px;background-size: cover;margin-right:50px;margin-top:25px"></div>
                        <div><h1 style="font-size:30px; color:#000;">¿Has solicitado <br/>cambiar tu <br/>contraseña?</h1></div>
                    </div>
                </div>
            </div>

            <div style="background-color: #FFF; text-align: left; color: #595959;font-size:18px;padding: 40px 20px;">
                <p>Hola <b>'.$toName.',</b></p>
                <p>Utilice el siguiente enlace para restablecer su contraseña:</p>
                <a href="'.$baseUrl.''.$path.'/'.$userId.'">'.$baseUrl.''.$path.'/'.$userId.'</a>
                <br/>
                <p>Si no solicitó un cambio de contraseña, ignore el siguiente mensaje.
                Si tiene algún comentario o pregunta, no dude en comunicarse con nosotros a hgutierrez@qubitcapitalgroup.com</p>
            </div>

            <div style="background-color: #F6F6F6;font-size:18px;padding: 40px 20px;color: #595959;">
                <p><b>Qubit Capital: Genera tu 2da fuente de ingreso </b></p>
                <p>Este mensaje de correo electrónico contiene un enlace seguro. No comparta este correo
                electrónico. Si tiene preguntas sobre su contenido, póngase en contacto con el remitente
                directamente por la página web.
                </p>
            </div>

            <div style="background-color: #07487C;font-size:18px;padding: 10px 10px;text-align:center;">
                <a href="https://qubitcapitalgroup.com" style="color:#FFF;font-wigth:600;text-decoration:none;" >www.qubitcapitalgroup.com</a>
            </div>
        </body> 
        </html>'; 
 
    // Set content-type header for sending HTML email 
    $headers = "MIME-Version: 1.0" . "\r\n"; 
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
    
    // Additional headers 
    $headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n"; 
    //$headers .= 'Cc: welcome@example.com' . "\r\n"; 
    //$headers .= 'Bcc: welcome2@example.com' . "\r\n"; 
    
    
	$responseMail = mail($to, $subject, $htmlContent, $headers);

    if($responseMail == 0){
      echo json_encode($response->createSimpleResponse("No se pudo enviar el correo", 0, false, 201, error_get_last()));
    }else{
      echo json_encode($response->createSimpleResponse("El correo fue enviado satisfactoriamente.", 1, true, 201, null));
    }

  break;


  case "sendAccountCreated":

    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);

    $to = $data['to'];
    $toName = $data['toName'];
    $userName = $data['userName'];
    $password = $data['password'];

    $subject = "Registro de inversionista"; 

    $htmlContent = ' 
        <html> 
        <head> 
            <title>Qubit Capital</title> 
        </head> 
        <body style="background-color: #FFF;"> 
            <div style="background-color: #066EA6; padding: 10px 40px;">
                <div style="background-image: url(https://qubit.imbamanager.com/assets/galeria/logo.png); width: 100px; height: 100px;background-size: cover;"></div>
            </div>

            <div style="background-color: #F6F6F6; margin: 20px; width: 96%; display: flex;">
                <div style="background-color: #F6F6F6; margin: auto;">
                    <div style="display: flex; flex-direction: row; padding: 30px;">
                        <div style="background-image: url(https://qubit.imbamanager.com/assets/galeria/send-mail.png); width: 149px; height: 120px;background-size: cover;margin-right:50px;margin-top:25px"></div>
                        <div><h1 style="font-size:30px; color:#000;">¡Su cuenta ha <br/>sido registrada <br/>correctamente!</h1></div>
                    </div>
                </div>
            </div>

            <div style="background-color: #FFF; text-align: left; color: #595959;font-size:18px;padding: 20px 20px 40px 20px;line-height:18px;">
                <p>Hola <b>'.$toName.',</b></p>
                <p>Gracias por unirse a Qubit Capital.</p>
                <p>A partir de ahora ya puedes acceder a la plataforma web con los siguientes datos:</p>
                <br/>
                <p>Usuario: '.$userName.'<br/></p>
                <p>Contraseña: '.$password.'<br/></p>
                <p><a href="'.$baseUrl.'">'.$baseUrl.'</a></p>
                <br/>
                <p>Si tiene algún problema para iniciar sesión en su cuenta, comuníquese con nosotros a <a href="mailto:s.rubini@qubitcapitalgroup.com">s.rubini@qubitcapitalgroup.com</a></p> 
            </div>

            <div style="background-color: #F6F6F6;font-size:18px;padding: 40px 20px;color: #595959;">
                <p><b>Qubit Capital: Genera tu 2da fuente de ingreso </b></p>
                <p>Este mensaje de correo electrónico contiene un enlace seguro. No comparta este correo
                electrónico. Si tiene preguntas sobre su contenido, póngase en contacto con el remitente
                directamente por la página web.
                </p>
            </div>

            <div style="background-color: #07487C;font-size:18px;padding: 10px 10px;text-align:center;">
                <a href="https://qubitcapitalgroup.com" style="color:#FFF;font-wigth:600;text-decoration:none;" >www.qubitcapitalgroup.com</a>
            </div>
        </body> 
        </html>'; 
 
    // Set content-type header for sending HTML email 
    $headers = "MIME-Version: 1.0" . "\r\n"; 
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
    
    // Additional headers 
    $headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n"; 
    //$headers .= 'Cc: welcome@example.com' . "\r\n"; 
    //$headers .= 'Bcc: welcome2@example.com' . "\r\n"; 
    
    
	$responseMail = mail($to, $subject, $htmlContent, $headers);

    if($responseMail == 0){
      echo json_encode($response->createSimpleResponse("No se pudo enviar el correo", 0, false, 201, error_get_last()));
    }else{
      echo json_encode($response->createSimpleResponse("El correo fue enviado satisfactoriamente.", 1, true, 201, null));
    }

  break;


  case "sendRegisterFail":

    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);

    $to = $data['to'];
    $toName = $data['toName'];

    $subject = "No paso la verificación del proceso"; 

    $htmlContent = ' 
        <html> 
        <head> 
            <title>Qubit Capital</title> 
        </head> 
        <body style="background-color: #FFF;"> 
            <div style="background-color: #066EA6; padding: 10px 40px;">
                <div style="background-image: url(https://qubit.imbamanager.com/assets/galeria/logo.png); width: 100px; height: 100px;background-size: cover;"></div>
            </div>

            <div style="background-color: #F6F6F6; margin: 20px; width: 96%; display: flex;">
                <div style="background-color: #F6F6F6; margin: auto;">
                    <div style="display: flex; flex-direction: row; padding: 30px;">
                        <div style="background-image: url(https://qubit.imbamanager.com/assets/galeria/alerta.png); width: 120px; height: 120px;background-size: cover;margin-right:50px;margin-top:25px"></div>
                        <div><h1 style="font-size:30px; color:#000;">Su registro no pasó <br/>la verificación del <br/>proceso</h1></div>
                    </div>
                </div>
            </div>

            <div style="background-color: #FFF; text-align: left; color: #595959;font-size:18px;padding: 20px 20px 40px 20px;line-height:18px;">
                <p>Hola <b>'.$toName.',</b></p>
                <br/>
                <p>Lamento comunicarte que no se logró continuar con el proceso de registro. Para mayor detalle enviar un correo a la página web.</p>
                <p><a href="'.$baseUrl.'">'.$baseUrl.'</a></p>
            </div>

            <div style="background-color: #F6F6F6;font-size:18px;padding: 40px 20px;color: #595959;">
                <p><b>Qubit Capital: Genera tu 2da fuente de ingreso </b></p>
                <p>Este mensaje de correo electrónico contiene un enlace seguro. No comparta este correo
                electrónico. Si tiene preguntas sobre su contenido, póngase en contacto con el remitente
                directamente por la página web.
                </p>
            </div>

            <div style="background-color: #07487C;font-size:18px;padding: 10px 10px;text-align:center;">
                <a href="https://qubitcapitalgroup.com" style="color:#FFF;font-wigth:600;text-decoration:none;" >www.qubitcapitalgroup.com</a>
            </div>
        </body> 
        </html>'; 
 
    // Set content-type header for sending HTML email 
    $headers = "MIME-Version: 1.0" . "\r\n"; 
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
    
    // Additional headers 
    $headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n"; 
    //$headers .= 'Cc: welcome@example.com' . "\r\n"; 
    //$headers .= 'Bcc: welcome2@example.com' . "\r\n"; 
    
    
	$responseMail = mail($to, $subject, $htmlContent, $headers);

    if($responseMail == 0){
      echo json_encode($response->createSimpleResponse("No se pudo enviar el correo", 0, false, 201, error_get_last()));
    }else{
      echo json_encode($response->createSimpleResponse("El correo fue enviado satisfactoriamente.", 1, true, 201, null));
    }

  break;


  case "sendRegisterSuccessful":

    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);

    $to = $data['to'];
    $toName = $data['toName'];
    $path = $data['path'];

    $subject = "Registro de cuenta"; 

    $htmlContent = ' 
        <html> 
        <head> 
            <title>Qubit Capital</title> 
        </head> 
        <body style="background-color: #FFF;"> 
            <div style="background-color: #066EA6; padding: 10px 40px;">
                <div style="background-image: url(https://qubit.imbamanager.com/assets/galeria/logo.png); width: 100px; height: 100px;background-size: cover;"></div>
            </div>

            <div style="background-color: #F6F6F6; margin: 20px; width: 96%; display: flex;">
                <div style="background-color: #F6F6F6; margin: auto;">
                    <div style="display: flex; flex-direction: row; padding: 30px;">
                        <div style="background-image: url(https://qubit.imbamanager.com/assets/galeria/send-mail.png); width: 149px; height: 120px;background-size: cover;margin-right:50px;margin-top:25px"></div>
                        <div><h1 style="font-size:30px; color:#000;">Su cuenta pasó<br/>el proceso <br/>de verificación</h1></div>
                    </div>
                </div>
            </div>

            <div style="background-color: #FFF; text-align: left; color: #595959;font-size:18px;padding: 20px 20px 40px 20px;line-height:18px;">
                <p>Hola <b>'.$toName.',</b> ¡Felicitaciones! Todo conforme con el proceso de verificación.</p>
                <br/>
                <p>Adjunto encontrarás un borrador de contrato y certificado de participación con una inversión teórica de US$10,000. Además, también le compartimos el reglamento del Fondo en el siguiente <a href="https://qubit.imbamanager.com/assets/galeria/QubitCapital-ReglamentoFondoV.09.05.22.pdf">link</a>. 
                <br/>
                El siguiente paso sería el depósito de los fondos a la cuenta del Fondo:</p>

                <ul>
                    <li>Fondo Qubit Capital Gold Fund I</li>
                    <li>RUC 20609483289</li>
                    <li>Cuenta Banco Interbank:</li>
                        <ul style="font-weight: bold">
                            <li>Cuenta Corriente Interbank: 2003004188893</li>
                            <li>Cuenta Interbancario es: 00320000300418889331</li>
                        </ul>
                </ul>

                <p>
                Una vez realizado el depósito, ingresa el monto invertido y adjunta el comprobante o voucher de depósito en el siguiente <a href="'.$baseUrl.''.$path.'">link</a>.
                <br/><br/>
                Un miembro del equipo validará tu inversión. Y se calculará el valor cuota de ingreso y número de cuotas correspondientes de acuerdo con el día de la inversión. Con los datos calculados, se genera el contrato y certificado de participación correspondiente al presente trimestre.
                </p>
                <p>¡Bienvenidos a Qubit Capital! Bienvenidos a tu 2da fuente de ingreso pasivo y recurrente en el tiempo.</p>
            </div>

            <div style="background-color: #F6F6F6;font-size:18px;padding: 40px 20px;color: #595959;">
                <p>
                    El respectivo correo tiene una duración de 7 días hábiles. Esperamos su pronta respuesta. Este mensaje de correo electrónico contiene un enlace seguro. No comparta este correo electrónico. Si tiene preguntas sobre su contenido, póngase en contacto con el remitente directamente por la página web.
                </p>
            </div>

            <div style="background-color: #07487C;font-size:18px;padding: 10px 10px;text-align:center;">
                <a href="https://qubitcapitalgroup.com" style="color:#FFF;font-wigth:600;text-decoration:none;" >www.qubitcapitalgroup.com</a>
            </div>
        </body> 
        </html>'; 
 
    // Set content-type header for sending HTML email 
    $headers = "MIME-Version: 1.0" . "\r\n"; 
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
    
    // Additional headers 
    $headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n"; 
    //$headers .= 'Cc: welcome@example.com' . "\r\n"; 
    //$headers .= 'Bcc: welcome2@example.com' . "\r\n"; 
    
    
	$responseMail = mail($to, $subject, $htmlContent, $headers);

    if($responseMail == 0){
      echo json_encode($response->createSimpleResponse("No se pudo enviar el correo", 0, false, 201, error_get_last()));
    }else{
      echo json_encode($response->createSimpleResponse("El correo fue enviado satisfactoriamente.", 1, true, 201, null));
    }

  break;



  case "sendNotification":

    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);

    $to = $adminEmail;
    $toName = $data['toName'];
    $action = $data['action'];
    $amount = $data['amount'];

    $subject = "Notificación"; 

    $htmlContent = ' 
        <html> 
        <head> 
            <title>Qubit Capital</title> 
        </head> 
        <body style="background-color: #FFF;"> 
            <div style="background-color: #066EA6; padding: 10px 40px;">
                <div style="background-image: url(https://qubit.imbamanager.com/assets/galeria/logo.png); width: 100px; height: 100px;background-size: cover;"></div>
            </div>

            <div style="background-color: #FFF; text-align: left; color: #595959;font-size:18px;padding: 20px 20px 40px 20px;line-height:18px;">
                <p>La persona <b>'.$toName.'</b>, acaba de realizar un <b>'.$action.'</b> de <b>'.$amount.' $</b>.</p>
            </div>

            <div style="background-color: #F6F6F6;font-size:18px;padding: 40px 20px;color: #595959;">
                <p><b>Qubit Capital: Genera tu 2da fuente de ingreso </b></p>
                <p>Este mensaje de correo electrónico contiene un enlace seguro. No comparta este correo
                electrónico. Si tiene preguntas sobre su contenido, póngase en contacto con el remitente
                directamente por la página web.
                </p>
            </div>

            <div style="background-color: #07487C;font-size:18px;padding: 10px 10px;text-align:center;">
                <a href="https://qubitcapitalgroup.com" style="color:#FFF;font-wigth:600;text-decoration:none;" >www.qubitcapitalgroup.com</a>
            </div>
        </body> 
        </html>'; 
 
    // Set content-type header for sending HTML email 
    $headers = "MIME-Version: 1.0" . "\r\n"; 
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
    
    // Additional headers 
    $headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n"; 
    //$headers .= 'Cc: welcome@example.com' . "\r\n"; 
    //$headers .= 'Bcc: welcome2@example.com' . "\r\n"; 
    
    
	$responseMail = mail($to, $subject, $htmlContent, $headers);

    if($responseMail == 0){
      echo json_encode($response->createSimpleResponse("No se pudo enviar el correo", 0, false, 201, error_get_last()));
    }else{
      echo json_encode($response->createSimpleResponse("El correo fue enviado satisfactoriamente.", 1, true, 201, null));
    }

  break;
  

}

?>