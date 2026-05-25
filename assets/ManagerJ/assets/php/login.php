<?php 
checkSession();
login();
function login()
{
    if (isset($_POST["loginbutton"]))
    {
        
        if(!empty ($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER["HTTP_X_REQUESTED_WITH"]) == "xmlhttprequest")
        {
            require_once 'conexion.php';
            sleep(2);
            $username = mysqli_real_escape_string($conexion,$_POST['username']) ;
            $password = mysqli_real_escape_string( $conexion,$_POST['password']);
            $sql = "SELECT * FROM Admin WHERE (usuario = '$username' OR correo='$username')";
            $result = $conexion->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $hash_almacenado = $row['password'];
                if ((password_verify($password, $hash_almacenado))) {
                
                    session_start();
                    $_SESSION['username'] = $username;
                    $response = array('messageprocedurelog' => true, 'message' => "User and Password correct " );
                    echo json_encode($response);     

                
                } 
            }
            else {
                $conexion->close();
                $response = array('messageprocedurelog' => false, 'message' => "User and Password don't match");
                echo json_encode($response);        
            }
        
    }


}}


function checkSession()
{
    if (isset($_SESSION['username'])) {
        session_destroy();
    }
}
?>
