<?php
switch ($_GET['action']) {
    case 'swcat':
        mostrarcat();
        break;
    case 'addcat':
        crearCategoria();
        break;
    case 'editcat':
        actualizar();
        break;
    case 'delcat':
        borrar();
        break;
    case 'updatecat':
        modmostrar();
        break;
}




function crearCategoria()
{

    require_once 'conexprod.php';
    if (!empty($_FILES["imagen"]["name"])) {
        if (!empty($_POST["category_name"])) {

            $revisar = getimagesize($_FILES["imagen"]["tmp_name"]);
            if ($revisar !== false) {
                $category_name = $_POST['category_name'];
                $imagen = $_FILES['imagen']['name'];

                if ($conn->connect_error) {
                    die("Conexión fallida: " . $conn->connect_error);
                }
                $stmt = $conn->prepare("CALL InsertarCategoria(?,?)");
                $stmt->bind_param("ss", $category_name, $imagen);
                if ($stmt->execute()) {
                    $directorioActual = realpath(dirname(__FILE__));
                    $rutaHastaAssets = realpath($directorioActual . "/../../..");
                    $carpeta_destino = $rutaHastaAssets . "/img/imagenes_categorias/";
                    $ruta_destino = $carpeta_destino . $imagen;
                    $stmt->close();
                    $conn->close();
                    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_destino)) {
                        $response = array('messageprocedurecat' => true, 'message' => 'Categoria Creada Correctamente: ' . $category_name . '');
                        echo json_encode($response);
                    } else {
                        $response = array('messageprocedurecaterror' => true, 'message' => 'Error al mover la imagen al servidor');
                        echo json_encode($response);
                    }
                } else {
                    $response = array('messageprocedurecaterror' => true, 'message' => "Error al guardar la categoria: " . $stmt->error);
                    echo json_encode($response);
                }
            } else {
                $response = array('messageprocedurecaterror' => true, 'message' => 'Error: No se recibió una imagen válida');
                echo json_encode($response);
            }
        } else {
            $response = array('messageprocedurecaterror' => true, 'message' => 'Error: No se recibió una categoria');
            echo json_encode($response);
        }
    } else {
        $response = array('messageprocedurecaterror' => true, 'message' => 'Error: No se recibió ninguna imagen');
        echo json_encode($response);
    }
}
function mostrarcat()
{

    require_once 'conexprod.php';
    $draw = $_POST['draw'];
    $row = $_POST['start'];
    $rowperpage = $_POST['length'];
    $columnIndex = $_POST['order'][0]['column'];
    $columnName = $_POST['columns'][$columnIndex]['data'];
    $columnSortOrder = $_POST['order'][0]['dir'];
    $searchValue = $_POST['search']['value'];
    $searchValue = "AND (categoria LIKE '%" . $searchValue . "%')";
    if ($searchValue != '') {
        $searchQuery = " AND (categoria LIKE categoria) ";
        $searchArray = array(
            'categoria' => "%$searchValue%"

        );
    }

    $first_query = "SELECT COUNT(*) AS allcount FROM categorias ";
    $result = mysqli_query($conn, $first_query);
    $records = $result->fetch_assoc();

    $totalRecords = $records['allcount'];

    $second_query = "SELECT COUNT(*) AS allcount FROM categorias WHERE 1  " . $searchValue;
    $result = mysqli_query($conn, $second_query);
    $records = $result->fetch_assoc();
    $totalRecordwithFilter = $records['allcount'];

    $stmt = $conn->prepare("SELECT categoria, categoria_id ,imagen FROM categorias WHERE 1 " . $searchValue . " ORDER BY " . $columnName . " " . $columnSortOrder . " LIMIT ?, ?");
    $stmt->bind_param("ii", $row, $rowperpage);
    $stmt->execute();

    if ($stmt) {
        $result = $stmt->get_result();
        $empRecords = $result->fetch_all(MYSQLI_ASSOC);
        $data = array();

        foreach ($empRecords as $row) {
            $categoria = $row['categoria'];
            $categoria_id = $row['categoria_id'];
            $imagen = $row['imagen'];
            $directorioActual = realpath(dirname(__FILE__));
            $rutaHastaAssets = realpath($directorioActual . "/../../..");
            $ruta_imagen = $rutaHastaAssets . '/img/imagenes_categorias/' . $imagen;
            $ruta_con_extension = $ruta_imagen;
            if (file_exists($ruta_con_extension)) {

                $imagen_html = '<center><img style="max-width: 150px; max-height: 150px;" src="' . '../img/imagenes_categorias/' . $imagen . '" alt="Imagen de la categoría"></center>';
            } else {
                $imagen_html = '<center><img style="max-width: 150px; max-height: 150px;" src="' . '../img/imagenes_categorias/NotFound.png" alt="Imagen categoria"></center>';
            }
            $botones = acciones($categoria_id);

            $data[] = array(
                "categoria" => $categoria,
                "imagen" => $imagen_html,
                "botones" => $botones,
            );
        }
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        );

        echo json_encode($response);
    } else {
        echo "Error en la preparación de la consulta: " . mysqli_error($conn);
    }
    $stmt->close();
    $conn->close();
}

function acciones($categoria_id)
{

    return '<center>
    <form>
    <button type="button" class="btn btn-primary col-6 text-center" id="btn-swmodcategory"
        data-toggle="modal" data-target="#modificarcategoria" data-categoria-id="' . $categoria_id . '"><i class="bi bi-pencil-square"> 
        </i></button>
    </form>
    <br>
    <form>
    <button type="button" class="btn btn-danger col-6 text-center" onclick="deleteCategoria(' . $categoria_id . ')" ><i class="bi bi-trash-fill"> </i></button>
    </form>



</center>';
}
function borrar()
{

    include 'conexprod.php';
    $id_categoria = $_POST['categoria_id_delete'];


    $get_category_name_query = "SELECT categoria,imagen FROM categorias WHERE categoria_id = $id_categoria";
    $category_name_result = mysqli_query($conn, $get_category_name_query);
    $category_name = "";

    if ($category_name_result && mysqli_num_rows($category_name_result) > 0) {
        $row = mysqli_fetch_assoc($category_name_result);
        $category_name = $row['categoria'];
    }

    $check_products_query = "SELECT COUNT(*) AS product_count FROM productos WHERE categoria_id = $id_categoria";
    $check_products_result = mysqli_query($conn, $check_products_query);

    if ($check_products_result) {
        $product_count = mysqli_fetch_assoc($check_products_result)['product_count'];

        if ($product_count > 0) {
            echo json_encode(array('messageprocedurecatsuccess' => false, 'message' => 'No se puede borrar la categoría. Hay productos asociados.'));
        } else {
            $delete_category_query = "DELETE FROM categorias WHERE categoria_id = $id_categoria";
            $delete_category_result = mysqli_query($conn, $delete_category_query);


            $directorioActual = realpath(dirname(__FILE__));
            $rutaHastaAssets = realpath($directorioActual . "/../..");
            $carpeta_destino = $rutaHastaAssets . "/img/imagenes_categorias/";
            $imagen_existente = $carpeta_destino . $row['imagen'];

            if (file_exists($imagen_existente)) {
                unlink($imagen_existente);
            }

            if ($delete_category_result) {
                echo json_encode(array('messageprocedurecatsuccess' => true, 'message' => 'Categoría borrada correctamente: ' . $category_name . ''));
            } else {
                echo json_encode(array('messageprocedurecatsuccess' => false, 'message' => 'Error al borrar la categoría: ' . mysqli_error($conn)));
            }
        }
    } else {
        echo json_encode(array('messageprocedurecatsuccess' => false, 'message' => 'Error al verificar productos: ' . mysqli_error($conn)));
    }

    $conn->close();
}




function actualizar()
{
    include 'conexprod.php';

    $category_name = $_POST['categoria'];
    $id_categoria = $_POST['categoria_id'];

    // Consultar la categoría actual
    $qry = "SELECT categoria, imagen FROM categorias WHERE categoria_id = $id_categoria";
    $rst = mysqli_query($conn, $qry);

    if ($rst && mysqli_num_rows($rst) > 0) {
        $row = mysqli_fetch_assoc($rst);
        $categoria_actual = $row['categoria'];

        // Actualizar la categoría
        $query_actualizar_categoria = "UPDATE categorias SET categoria = '$category_name'";

        // Verificar si se cargó una nueva imagen
        if (!empty($_FILES["imagen"]["name"])) {
            $imagen = $_FILES['imagen']['name'];
            $query_actualizar_categoria .= ", imagen = '$imagen'";

            // Eliminar la imagen anterior si existe
            $directorioActual = realpath(dirname(__FILE__));
            $rutaHastaAssets = realpath($directorioActual . "/../..");
            $carpeta_destino = $rutaHastaAssets . "/img/imagenes_categorias/";
            $ruta_destinotem = $carpeta_destino . $row['imagen'];
            if (file_exists($ruta_destinotem)) {
                unlink($ruta_destinotem);
            }

            // Mover la nueva imagen al servidor
            $ruta_destino = $carpeta_destino . $imagen;
            if (!move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_destino)) {
                $response = array('messageprocedurecatediterror' => true, 'message' => 'Error al mover la imagen al servidor');
                echo json_encode($response);
                return;
            }
        }

        $query_actualizar_categoria .= " WHERE categoria_id = $id_categoria";
        mysqli_query($conn, $query_actualizar_categoria);

        $rst->close();
        $conn->close();
        if ($categoria_actual == $category_name) {
            $response = array('messageprocedurecatedit' => true, 'message' => 'Datos modificados correctamente: ' . $categoria_actual);
        } else {
            $response = array('messageprocedurecatedit' => true, 'message' => 'Datos modificados correctamente: ' . $categoria_actual . ' a ' . $category_name);
        }

        echo json_encode($response);
    } else {
        $response = array('messageprocedurecatediterror' => true, 'message' => 'Error: la categoría no fue encontrada');
        echo json_encode($response);
    }
}



function modmostrar()
{

    include 'conexprod.php';
    $categoria_id = $conn->real_escape_string($_GET['categoria_id']);
    $sql = "SELECT categoria, imagen FROM categorias WHERE categoria_id = '$categoria_id'";
    $result = mysqli_query($conn, $sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Obtener la dirección completa de la imagen
        $directorioActual = realpath(dirname(__FILE__));
        $rutaHastaAssets = realpath($directorioActual . "/../..");
        $ruta_imagen = $rutaHastaAssets . '/img/imagenes_categorias/' . $row['imagen'];
        if (file_exists($ruta_imagen)) {

            $row['imagen'] = '<center><img style="max-width: 150px; max-height: 150px;" src="' . '../img/imagenes_categorias/' . $row['imagen'] . '" alt="Imagen categoria"></center>';
        } else {
            $row['imagen'] = '<center><img style="max-width: 150px; max-height: 150px;" src="' . '../img/imagenes_categorias/NotFound.png" alt="Imagen categoria"></center>';
        }
        echo json_encode($row);
    } else {
        echo json_encode([]);
    }
    $conn->close();
}
