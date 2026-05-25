<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
     // Recoge los datos del formulario
        $nombre = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $motivo = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS);
        $mensaje = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);
        
        // Validaciones adicionales
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
            $respuesta = array('status' => 'error', 'message' => 'El formato del correo electrónico no es válido.');
           
        } elseif (empty($nombre) || $email === false || empty($motivo) || empty($mensaje)) {
            $respuesta = array('status' => 'error', 'message' => 'Todos los campos son obligatorios.');                
            
            
        } else {
        $nombre = $_POST['name'];
        $email = $_POST['email'];
        $motivo = $_POST['subject'];
        $mensaje = $_POST['message'];
        $correo_destino = "correo@example.com";
        $asunto = $motivo;
        $cuerpo_mensaje = "Nombre: $nombre\n";
        $cuerpo_mensaje .= "Email: $email\n";
        $cuerpo_mensaje .= "Motivo: $motivo\n";
        $cuerpo_mensaje .= "Mensaje:\n$mensaje";
        $correo_destino = "jorgealejandro@importadorajac.com";
        $cabeceras = "From: $email\r\n";

        if (mail($correo_destino, $asunto, $cuerpo_mensaje, $cabeceras)) {
            $respuesta = array('status' => 'success', 'message' => 'Mensaje enviado con éxito');
        } else {
            $respuesta = array('status' => 'error', 'message' => 'Error al enviar el mensaje, contacte con el Administrador');
        }}
        header('Content-Type: application/json');
        echo json_encode($respuesta);
        
} else {
    $respuesta = array('status' => 'error', 'message' => 'Error en la solicitud, contacte con el Administrador');
    header('Content-Type: application/json');
    echo json_encode($respuesta);
}
?>
