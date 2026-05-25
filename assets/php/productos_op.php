<?php
allproducts();
    function allproducts()
    {
        include 'conn.php';
        $pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 1;
        $categoria = isset($_GET['categoria']) ? $_GET['categoria'] : null;
        $productosPorPagina = 6;
        $offset = ($pagina - 1) * $productosPorPagina;
        $query = "SELECT p.producto_id, p.producto,p.categoria_id FROM productos p";

        if ($categoria) {
            $categoria = $conexion->real_escape_string($categoria);
            $query .= " JOIN categorias c ON p.categoria_id = c.categoria_id WHERE c.categoria = '$categoria'";
        }
        $query .= " LIMIT $offset, $productosPorPagina";
        $result = $conexion->query($query);

        // Recopila los productos en un array
        $productos = array();
        $extensionesPermitidas = array('jpg', 'png', 'jpeg', 'gif');
        while ($row = $result->fetch_assoc()) {
            
            $ruta_imagen = '../img/imagenes_productos/' . $row['producto_id'];
            // Itera sobre las extensiones permitidas y selecciona la primera que encuentre
            
            foreach ($extensionesPermitidas as $extension) {
                
                $ruta_con_extension = $ruta_imagen . '.' . $extension;
                if (file_exists($ruta_con_extension)) {
                    
                    $row['imagen'] = $ruta_con_extension;
                
                    break;
                }
                
            }
            $productos[] = $row;
        }

        // Consulta para obtener el total de productos (necesario para la paginación)
        $queryTotal = "SELECT COUNT(*) as total FROM productos";
        $resultTotal = $conexion->query($queryTotal);
        $totalProductos = $resultTotal->fetch_assoc()['total'];
        $totalPaginas = ceil($totalProductos / $productosPorPagina);

        // Devuelve los productos y el total de páginas en formato JSON
        header('Content-Type: application/json');
        echo json_encode(['productos' => $productos, 'totalPaginas' => $totalPaginas]);

        // Cierra la conexión
        $conexion->close();

    }


    



?>
