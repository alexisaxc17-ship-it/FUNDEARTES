<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
// Load Composer's autoloader
require  __DIR__ . '/../vendor/autoload.php';

function sendEmail($para_usuario,$asunto,$mensaje){
	// Instantiation and passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                    // Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
    $mail->Username   = 'cuellargus41@gmail.com';                     // SMTP username   -- tucorreoelectronico@gmail.com
    $mail->Password   = 'xtsb zjyz dbjm wxwu';                               // SMTP password 
    $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted
    $mail->Port       = 587;                                    // TCP port to connect to

    //Recipients
    $mail->setFrom('cuellargus41@gmail.com', 'FundeArtes');
    $mail->addAddress($para_usuario);     // Add a recipient
   
    // Content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = $asunto;
    $mail->Body    = $mensaje;
 
    $mail->send();
    	
	} catch (Exception $e) {
    	echo 'Mensaje no puedo ser enviado. Mailer Error: ', $mail->ErrorInfo;
	}
}

?>