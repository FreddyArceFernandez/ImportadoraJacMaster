<?php
if (isset($_GET['id'])) {
    singleproduct($_GET['id']);
    

}
if(isset($_GET['categoria_id'])){
    relationproduct($_GET['categoria_id']);
}
function singleproduct($idProducto) {
    include 'conn.php';
    $sql = "SELECT * FROM productos WHERE producto_id = $idProducto";
    $result = $conexion->query($sql);
    $extensionesPermitidas = array('jpg', 'png', 'jpeg', 'gif');

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $imagen = '../img/imagenes_productos/' . $row['producto_id'];

        foreach ($extensionesPermitidas as $extension) {
            $imagenCompleta = $imagen . '.' . $extension;

            if (file_exists($imagenCompleta)) {
                $row['imagen'] = $imagenCompleta;
                break;
            }
        }
        $productoDetalles = array(
            'imagen' => $row['imagen'],
            'producto' => $row['producto'],
            'marca' => $row['marca'],
            'descripcion' => $row['descripcion'],
            'categoria_id' => $row['categoria_id']
        );
        echo json_encode($productoDetalles);
    } else {

        echo json_encode(array('error' => 'Producto no encontrado'));
    }
    $conexion->close();

}

function relationproduct($categoriaId)
{
    include 'conn.php';



    $sql = "SELECT * FROM productos WHERE categoria_id = $categoriaId LIMIT 6";
    $result = $conexion->query($sql);
    $extensionesPermitidas = array('jpg', 'png', 'jpeg', 'gif');
    $productosRelacionados = array();

    while ($row = $result->fetch_assoc()) {
        $imagen = '../img/imagenes_productos/' . $row['producto_id'];

        foreach ($extensionesPermitidas as $extension) {
            $imagenCompleta = $imagen . '.' . $extension;

            if (file_exists($imagenCompleta)) {
                $row['imagen'] = $imagenCompleta;
                break;
            }
        }
        $productosRelacionados[] = array(
            'producto' => $row['producto'],
            'producto_id' => $row['producto_id'],
            'imagen' => $row['imagen']
        );
    }


    echo json_encode($productosRelacionados);
    $conexion->close();


}
?>