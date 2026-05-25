<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo json_encode(['status' => 'unauthenticated']);
}
if (isset($_GET['logoutbtn'])) {
    if (isset($_SESSION['username'])) {
        unset($_SESSION['username']); 
    }

    $datos_cookie = session_get_cookie_params();
    setcookie(session_name(), '', time()-999999, $datos_cookie["path"], 
    $datos_cookie["domain"], 
    $datos_cookie["secure"],               
    $datos_cookie["httponly"]);

    $response = array('sesionCerrada' => true, 'logoutbtn' => ($_GET['logoutbtn']));
    echo json_encode($response);

    exit;
}
?>
