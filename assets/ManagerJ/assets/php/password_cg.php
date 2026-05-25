<?php
user_cg();
function user_cg()
{
    if (isset($_POST["loginbutton"]))
    {
        include 'conexion.php';

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $currentPassword = $_POST["currentPassword"];
            $newPassword = $_POST["newPassword"];
            $userId = 1; 
            $query = "SELECT password FROM Admin WHERE usuario_id = $userId";
            $result = $conexion->query($query);
            $passHash = password_hash($newPassword, PASSWORD_DEFAULT);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $storedPassword = $row["password"];
                if ($currentPassword == $storedPassword) {
                    $updateQuery = "UPDATE Admin SET password = '$passHash' WHERE usuario_id = $userId";

                    if ($conexion->query($updateQuery) === TRUE) {
                        echo "success";
                    } else {
                        echo "error";
                    }
                } else {
                    echo "error";
                }
            } else {
                echo "error";
            }
            $conexion->close();
        } else {
            header("HTTP/1.1 400 Bad Request");
            echo "Bad Request";
        }

    }
    if (isset($_POST["createUserBtn"])) {
    
        include 'conexion.php';
        
        $username = mysqli_real_escape_string($conexion, $_POST["username"]);
        $password = $_POST["newPassword"];
        $email = $_POST["email"];
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $checkQuery = "SELECT * FROM Admin WHERE usuario = '$username'";
        $checkResult = $conexion->query($checkQuery);
        if($email == null){
            $email = "no_email";
        }
        if ($checkResult->num_rows > 0) {
            echo "user_exists";
        } else {
            $insertQuery = "INSERT INTO Admin (usuario, password,correo) VALUES ('$username', '$hash', '$email')";
            if ($conexion->query($insertQuery) === TRUE) {
                echo "success";
            } else {
                echo "error";
            }
        }
    
        $conexion->close();
    }
    

}

?>
