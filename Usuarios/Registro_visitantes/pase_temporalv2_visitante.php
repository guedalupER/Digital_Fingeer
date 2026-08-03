<?php
require '../../conexion.php'; 
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'phpqrcode/qrlib.php'; 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre            = $_POST['nombre'];
    $apellido_paterno  = $_POST['apellido_paterno'];
    $apellido_materno  = $_POST['apellido_materno'];
    $lugar_procedencia = $_POST['lugar_procedencia'];
    $correo            = $_POST['correo'];
    $motivo_visita     = $_POST['motivo_visita'];
    $area_destino_id   = $_POST['area_destino'];
    $placa_vehiculo    = $_POST['placa_vehiculo'] ?? null;
    $fecha             = $_POST['fecha'];
    $hora_entrada      = $_POST['hora_entrada'];
    $tipo_visitante    = $_POST['tipo_visitante'];

    $codigoQR = "QR_" . uniqid();
    
    // URL del QR debe apuntar DIRECTAMENTE a registrar_salida.php
    $baseUrl = "http://localhost/DFA_4/Usuarios/Registro_visitantes/"; 
    $urlQR = $baseUrl . "registrar_salida.php?codigo=" . urlencode($codigoQR);

    $tempDir = sys_get_temp_dir() . '/';
    $qrFile  = $tempDir . $codigoQR . '.png';
    QRcode::png($urlQR, $qrFile, QR_ECLEVEL_L, 6);

    $stmt = $conn->prepare("INSERT INTO visitantes 
        (nombre, apellido_paterno, apellido_materno, lugar_procedencia, motivo_visita, correo_electronico, tipo_visitante, codigo_qr, placa_vehiculo, id_area_destino) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssssssi", 
        $nombre, $apellido_paterno, $apellido_materno, 
        $lugar_procedencia, $motivo_visita, $correo, 
        $tipo_visitante, $codigoQR, $placa_vehiculo, $area_destino_id
    );

    if ($stmt->execute()) {
        $id_visitante = $stmt->insert_id;
        $stmt2 = $conn->prepare("INSERT INTO entradasalidas (fecha, hora_entrada, id_visitante) VALUES (?, ?, ?)");
        $stmt2->bind_param("ssi", $fecha, $hora_entrada, $id_visitante);
        $stmt2->execute();
        $stmt2->close();

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'rixard9nan8z@gmail.com';
            $mail->Password   = 'ipbo fxcr adso tzvz';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('rixard9nan8z@gmail.com', 'Digital Fingers Access');
            $mail->addAddress($correo, $nombre);

            $mail->isHTML(true);
            $mail->Subject = 'QR para Registrar Salida - Digital Finger Access';
            $mail->Body    = "
                <h3>QR para Registrar Salida</h3>
                <p>Hola <strong>$nombre $apellido_paterno $apellido_materno</strong>,</p>
                <p>Tu acceso ha sido registrado correctamente. Guarda este código QR y escanéalo al salir del edificio.</p>
                <p><strong>Motivo de visita:</strong> $motivo_visita</p>
                <p><strong>Fecha de entrada:</strong> $fecha $hora_entrada</p>
                <br>
                <div style='text-align: center;'>
                    <img src='cid:qrimage' alt='QR para salida' style='width: 200px; height: 200px; border: 2px solid #333;'><br>
                    <strong>ESCANÉAME AL SALIR</strong>
                </div>
                <br>
                <p><strong>IMPORTANTE:</strong> Este código QR es de un solo uso. Se invalidará automáticamente después de registrar tu salida.</p>
                <p>¡Gracias por tu visita!</p>
            ";

            $mail->addEmbeddedImage($qrFile, 'qrimage', 'qr_salida.png');
            $mail->send();

            $response = [
                "status" => "success",
                "message" => "Visitante registrado. Revisa tu correo para el QR de salida."
            ];
        } catch (Exception $e) {
            $response = ["status" => "warning", "message" => "Visitante guardado, pero error al enviar correo con QR: " . $e->getMessage()];
        }

        unlink($qrFile);
    } else {
        $response = ["status" => "error", "message" => "Error al guardar visitante: " . $stmt->error];
    }

    $stmt->close();
    $conn->close();
} else {
    $response = ["status" => "error", "message" => "Solicitud inválida."];
}

echo json_encode($response);
exit;
?>