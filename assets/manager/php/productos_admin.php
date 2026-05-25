    <?php
    save_producto();
    show_producto();
    delete_producto();
    modmostrarproducto();
    actualizarProducto();
    getcategoria();
    function save_producto()
    {  
        if(isset($_POST['save_product']))
        {
            require_once 'conexionDB.php';
            $producto = $_POST['producto'];
            $categoria = $_POST['categoria'];
            $marca = $_POST['marca'];
            $descripcion = $_POST['descripcion'];
            if (!empty($_FILES["imagen"]["name"])) {
                $revisar = getimagesize($_FILES["imagen"]["tmp_name"]);
                $extension = pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION);
                $directorioActual = realpath(dirname(__FILE__));
                $rutaHastaAssets = realpath($directorioActual . "/../..");
                $carpeta_destino = $rutaHastaAssets. "/img/imagenes_productos/";
                if ($revisar !== false) {

                    $stmt = $conexion->prepare("CALL InsertarProducto(?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $producto, $marca, $descripcion, $categoria);

                    // Ejecutar la consulta
                    if ($stmt->execute()) {
                        $ultimo_id = $conexion->query("SELECT LAST_INSERT_ID()")->fetch_assoc()['LAST_INSERT_ID()'];
                        
                        // Construye el nombre del archivo con el ID y la extensión
                        $nombre_archivo = $ultimo_id  .".". $extension;
                        $ruta_destino = $carpeta_destino . $nombre_archivo;

                        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_destino)) {
                            //echo "Datos e imagen guardados correctamente.";
                            $response = array('messageprocedure' => true, 'message' => 'Datos guardados correctamente');
                            echo json_encode($response);
                        } else {
                            $response = array('messageprocedureerror' => true, 'message' => 'Error al mover la imagen al servidor');
                            echo json_encode($response);
                        }

                    } else {
                        $response = array('messageprocedureerror' => true, 'message' => "Error al insertar producto: " . $stmt->error);
                        echo json_encode($response);
                        
                    }
                } else {
                    $response = array('messageprocedureerror' => true, 'message' => 'Error: No se recibió una imagen válida');
                        echo json_encode($response);
                }
            } else {
                $response = array('messageprocedureerror' => true, 'message' => 'Error: No se recibió ninguna imagen');
                        echo json_encode($response);
            }
            $stmt->close();
            $conexion->close();

        }
        
    }
    function show_producto()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST["delete_row"]) && !isset($_POST["modproductobtn"]) && !isset($_POST["save_product"]))
        {
            require_once 'conexionDB.php';
            $draw = $_POST['draw'];
            $row = $_POST['start'];
            $rowperpage = $_POST['length']; 
            $columnIndex = $_POST['order'][0]['column'];
            $columnName = $_POST['columns'][$columnIndex]['data']; 
            $columnSortOrder = $_POST['order'][0]['dir']; 
            $searchValue = $_POST['search']['value']; 
            $searchValue =  "AND (producto LIKE '%".$searchValue."%')";
            $first_query = "SELECT COUNT(*) AS allcount FROM productos ";
            $result = mysqli_query($conexion, $first_query);
            $records = $result->fetch_assoc();
        
            $totalRecords = $records['allcount'];
        
            $second_query = "SELECT COUNT(*) AS allcount FROM productos WHERE 1  " . $searchValue ;
            $result = mysqli_query($conexion, $second_query);
            $records = $result->fetch_assoc();
            $totalRecordwithFilter = $records['allcount'];
        
            $stmt = $conexion->prepare("SELECT producto, producto_id, categoria_id,marca,descripcion
            FROM productos WHERE 1 " . $searchValue . " ORDER BY " . $columnName . " " . $columnSortOrder . " LIMIT ?, ?");
            $stmt->bind_param("ii", $row, $rowperpage);
            $stmt->execute();
        
            if ($stmt) {
                $result = $stmt->get_result();
                $empRecords = $result->fetch_all(MYSQLI_ASSOC);
                $data = array();    
                foreach ($empRecords as $row) {
                    $producto = $row['producto'];
                    $producto_id = $row['producto_id'];
                    $categoria = $row['categoria_id'];
                    $marca=$row['marca'];
                    $categoria = getcategorias($categoria);               
                    $descripcion =$row['descripcion'];
                    $directorioActual = realpath(dirname(__FILE__));
                    $rutaHastaAssets = realpath($directorioActual . "/../..");
                    $ruta_imagen = $rutaHastaAssets .'/img/imagenes_productos/' . $producto_id;
                    $extensiones_validas = ['jpg', 'jpeg', 'png', 'gif'];
                    foreach ($extensiones_validas as $extension) {
                        $ruta_con_extension = $ruta_imagen . '.' . $extension;
                        if (file_exists($ruta_con_extension)) {
                            $imagen_html = '<center><img style="max-width: 150px; max-height: 150px;" src="' . '../img/imagenes_productos/'. $producto_id.'.' . $extension . '"alt="Imagen de la categoría"><center>';
                            break;  
                        }
                    }
                    $botones = acciones($producto_id);    
                    $data[] = array(
                        "producto" => $producto,
                        "categoria" => $categoria,
                        "marca" => $marca,
                        "descripcion" => $descripcion,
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
                echo "Error en la preparación de la consulta: " . mysqli_error($conexion);
            }     
            $stmt->close();
            $conexion->close();        
        }    
    }
    function getcategorias($categoria_id)
    {
        include 'conexionDB.php';
        $sql = "SELECT categoria FROM categorias WHERE categoria_id = $categoria_id";
        $result = $conexion->query($sql);
        if ($result->num_rows > 0) {
            $fila = $result->fetch_assoc();
            $valor = $fila['categoria']; 
        } 
        $conexion->close();
        return $valor;
    }
    function getcategoria()
    {
        if (isset($_GET['select_categoria'])) {
            include 'conexionDB.php';
            $query = "SELECT categoria_id, categoria FROM categorias";
            $result = $conexion->query($query);

            $categorias = array();

            while ($row = $result->fetch_assoc()) {
                $categorias[] = $row;
            }
            echo json_encode($categorias);
            $conexion->close();
        }
        
    
    }


    function acciones($producto_id){
            
        return '<center><form  id="editproducto" >
        <button type="button" class="btn btn-primary col-6 text-center" name="modif"
            data-toggle="modal" data-target="#modifproducto" data-producto-id="'.$producto_id.'">
        <i class="fas fa-pencil-alt"></i>
    </button>

    </form>

        <br>
        <form class="deleteForm" data-producto-id="'.$producto_id.'" action="../manager/php/productos_admin.php" method="post">
                <input type="hidden" name="producto_id" value="'.$producto_id.'">
                <button type="submit" name="delete_row" class="btn btn-danger col-6 text-center deleteButton">
                    <i class="fas fa-trash-alt"></i>
                </button>
        </form><center>
            
            
            ';
    }


    function delete_producto()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_row"])) {
            include 'conexionDB.php';
            $producto_id = $_POST['producto_id'];
            $first_query = "DELETE FROM productos WHERE producto_id =$producto_id";
            $result = mysqli_query($conexion, $first_query);
            if ($result) {
                $conexion->close();
                header("Location: ../productos.html");
                exit();
            } else {
                echo "Error: " . mysqli_error($conexion);
            }
            $conexion->close();
        }
    }
    function modmostrarproducto()
    {
        if (isset($_GET['producto_id'])) {
            include 'conexionDB.php';
            $producto_id = $conexion->real_escape_string($_GET['producto_id']);
            $sql = "SELECT producto, categoria_id, marca, descripcion FROM productos WHERE producto_id = '$producto_id'";
            $result = mysqli_query($conexion, $sql);
            if ($result->num_rows > 0) {
                $producto = $result->fetch_assoc();
                $sqlCategorias = "SELECT categoria_id, categoria FROM categorias";
                $resultCategorias = mysqli_query($conexion, $sqlCategorias);
                if ($resultCategorias->num_rows > 0) {
                    $categorias = $resultCategorias->fetch_all(MYSQLI_ASSOC);
                    $data = array('producto' => $producto, 'categorias' => $categorias);
                    echo json_encode($data);
                } else {
                    echo json_encode(array('producto' => $producto, 'categorias' => []));
                }
            } else {    
                echo json_encode([]);
            }

            $conexion->close();
        }
    }


    function actualizarProducto()
    {   



        if(isset($_POST["modproductobtn"]))
        {
            
            include 'conexionDB.php';
            $producto_id = $_POST['producto_id'];
            $producto = $_POST['productomod'];
            $categoria = $_POST['categoriamod'];
            $marca = $_POST['marcamod'];
            $descripcion = $_POST['descripcionmod'];
            $query_categoria = "UPDATE productos SET producto = '$producto', marca = '$marca', descripcion = '$descripcion', categoria_id = '$categoria' WHERE producto_id = $producto_id";
            $result = mysqli_query($conexion, $query_categoria);
            if (!empty($_FILES["imagenmod"]["name"])) {

                $extension = pathinfo($_FILES["imagenmod"]["name"], PATHINFO_EXTENSION);
                $directorioActual = realpath(dirname(__FILE__));
                $rutaHastaAssets = realpath($directorioActual . "/../..");
                $carpeta_destino = $rutaHastaAssets. "/img/imagenes_productos/";
                $imagen_existente = $carpeta_destino . $producto_id . "." . $extension;
        
                if (file_exists($imagen_existente)) {
                    unlink($imagen_existente);
                    
                }

                $revisar = getimagesize($_FILES["imagenmod"]["tmp_name"]);
                if ($revisar !== false) {
                    

                    $nombre_archivo = $producto_id  .".". $extension;
                    $ruta_destino = $carpeta_destino . $nombre_archivo;

                    if (move_uploaded_file($_FILES["imagenmod"]["tmp_name"], $ruta_destino)) {
                        $response = array('messageprocedureedit' => true, 'message' => 'Datos modificados correctamente');
                            echo json_encode($response);
                    } else {
                        $response = array('messageprocedureediterror' => true, 'message' => 'Error al mover la imagen al servidor');
                            echo json_encode($response);
                    }
                }
            }
            else
            {
                $response = array('messageprocedureedit' => true, 'message' => 'Datos guardados correctamente');
                echo json_encode($response);
            }

            
        
        }

        
        
    }
    ?>
