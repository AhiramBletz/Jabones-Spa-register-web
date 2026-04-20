<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger datos del formulario
    $nombre   = htmlspecialchars($_POST['nombre']);
    $dni      = htmlspecialchars($_POST['dni']);
    $correo   = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $celular  = htmlspecialchars($_POST['celular']);
    $detalle  = htmlspecialchars($_POST['detalle']); // Número de Serie
    $asunto   = htmlspecialchars($_POST['asunto']);  // Departamento

    $mail = new PHPMailer(true);

    try {
        // Configuración del Servidor SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'TU_CORREO@gmail.com'; // <--- Tu correo de salida
        $mail->Password   = 'TU_CLAVE_APLICACION'; // <--- Tu clave de aplicación de Google
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // --- DESTINATARIOS ---
        $mail->setFrom('ventas@JabonesSpa.G6', 'Jabones Spa');
        
        // 1. Se envía a la persona que se registró
        $mail->addAddress($correo, $nombre); 
        
        // 2. Se envía copia a SENATI
        $mail->addAddress('ucuro@senati.pe', 'Soporte SENATI'); 

        // Contenido del Correo
        $mail->isHTML(true);
        $mail->Subject = "Confirmación de Registro - Jabones Spa";
        
        $mail->Body = "
            <div style='font-family: sans-serif; border: 1px solid #eee; padding: 20px;'>
                <h2 style='color: #2a9d8f;'>🌿 ¡Registro Exitoso en Jabones Spa!</h2>
                <p>Hola <strong>$nombre</strong>, gracias por registrarte en nuestra plataforma.</p>
                <p>Estos son los datos que hemos recibido:</p>
                <ul>
                    <li><strong>DNI:</strong> $dni</li>
                    <li><strong>Celular:</strong> $celular</li>
                    <li><strong>S/N del Producto:</strong> $detalle</li>
                    <li><strong>Departamento:</strong> $asunto</li>
                </ul>
                <hr>
                <p style='font-size: 0.9em; color: #555;'>Nos pondremos en contacto contigo pronto.</p>
            </div>
        ";

        $mail->send();
        
        // Respuesta en pantalla
        echo "
        <div style='text-align: center; font-family: sans-serif; margin-top: 50px;'>
            <h2 style='color: green;'>✅ El correo ha sido enviado a $correo y a SENATI.</h2>
            <p><a href='index.html'>Volver a la página principal</a></p>
        </div>";

    } catch (Exception $e) {
        echo "❌ Error al enviar el correo: {$mail->ErrorInfo}";
    }
} else {
    header("Location: index.html");
}