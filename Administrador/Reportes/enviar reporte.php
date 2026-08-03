<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contenido = $_POST['contenido'] ?? '';
    $email = $_POST['email'] ?? '';

    if (empty($contenido) || empty($email)) {
        echo "Faltan datos.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'rixard9nan8z@gmail.com'; // tu correo Gmail
        $mail->Password   = 'ipbofxcradsotzvz';       // contraseña de aplicación
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('rixard9nan8z@gmail.com', 'Digital Finger Access');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Reporte generado desde Digital Finger Access';
        $mail->Body    = $contenido;

        $mail->send();
        echo 'Correo enviado con éxito.';
    } catch (Exception $e) {
        echo 'Error al enviar el correo: ', $mail->ErrorInfo;
    }
} else {
    echo "Método no permitido.";
}
