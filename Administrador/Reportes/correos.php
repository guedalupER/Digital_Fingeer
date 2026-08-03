<?php
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Establecer el tipo de contenido para devolver JSON
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar correo destinatario
    if (!isset($_POST['to']) || !filter_var($_POST['to'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Correo destinatario no válido.']);
        exit;
    }

    // Validar que se haya subido el archivo PDF sin errores
    if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['status' => 'error', 'message' => 'Error al subir el archivo PDF.']);
        exit;
    }

    $fileTmpPath = $_FILES['pdf']['tmp_name'];
    $fileName = $_FILES['pdf']['name'];
    $fileType = $_FILES['pdf']['type'];

    // Validar que el archivo sea un PDF
    if ($fileType !== 'application/pdf') {
        echo json_encode(['status' => 'error', 'message' => 'Solo se permiten archivos PDF.']);
        exit;
    }

    try {
        $mail = new PHPMailer(true);

        // Configuración SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'rixard9nan8z@gmail.com'; // Cambia por tu correo
        $mail->Password   = 'ipbo fxcr adso tzvz';    // Cambia por tu clave de aplicación
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Datos del remitente y destinatario
        $mail->setFrom('rixard9nan8z@gmail.com', 'Digital Fingers Access - Reportes');
        $mail->addAddress($_POST['to']);

        // Formato HTML y texto plano para el correo
        $mail->isHTML(true);
        $mail->Subject = 'Facultada de Ciencias Basicas Ingenieras y Tecnologias';
        $mail->Body    = "Su reprote ha sido proporcionado.<br><br>Saludos,<br>Digital Fingers.";
        $mail->AltBody = "Hola, adjunto formato.\n\nSaludos,\nDigital Fingers.";

        // Adjuntar el archivo PDF
        $mail->addAttachment($fileTmpPath, $fileName);

        // Enviar el correo
        $mail->send();

        echo json_encode(['status' => 'success', 'message' => 'Correo enviado correctamente.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error al enviar el correo: ' . $mail->ErrorInfo]);
    }
    exit;
}
?>
