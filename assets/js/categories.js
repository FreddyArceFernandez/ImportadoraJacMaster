$(document).ready(function () {
    var productosContainer = $('#productos-container');
    var paginationContainer = $('#pagination-container');
    var categoriasList = $('#categorias-list');

    var productosPorPagina = 3;
    $.ajax({
        url: '../php/cat_sw.php',
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            $.each(data, function (index, categoria) {
                var listItem = $('<li class="pb-3">');
                var anchor = $('<a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#" data-categoria="' + categoria.categoria + '">');
                anchor.text(categoria.categoria);
                listItem.append(anchor);
                categoriasList.append(listItem);
            });
            categoriasList.on('click', 'a', function (e) {
                e.preventDefault();
                var categoriaSeleccionada = $(this).data('categoria');
                cargarProductos(1, categoriaSeleccionada);
            });
        },
        error: function (error) {
            console.log('Error al cargar categorías:', error);
        }
    });

    $('a[name="CGPRD"]').on('click', function (e) {
        e.preventDefault();
        cargarProductos(1);
    });

    function cargarProductos(pagina, categoria) {
        var requestData = { pagina: pagina };
        if (categoria) {
            requestData.categoria = categoria;
        }

        $.ajax({
            url: '../php/productos_op.php',
            type: 'GET',
            dataType: 'json',
            data: requestData,
            success: function (data) {
                productosContainer.empty();
                $.each(data.productos, function (index, producto) {
                    var productHtml = `
                    <div class="col-md-4">
                    <div class="card mb-4 product-wap rounded-0">
                        <div class="card rounded-0">
                            <img class="card-img rounded-0 img-fluid d-block mx-auto" src="${producto.imagen}" style="width: 200px; height: 200px;" alt="Product Image">
                            <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                <ul class="list-unstyled">
                                    <li><a class="btn btn-danger text-white mt-2" id="swdetalle" data-id-producto="${producto.producto_id}"><i class="far fa-eye"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body">
                           <a id="swdetalle" data-id-producto="${producto.producto_id}" href="#" class="h3 text-decoration-none" style="color: blue; text-decoration: underline;">${producto.producto}</a>
                        </div>
                    </div>
                </div>
                `;
                    productosContainer.append(productHtml);
                });

                actualizarPaginacion(data.totalPaginas, pagina, categoria);
            },
            error: function (error) {
                console.log('Error al cargar productos:', error);
            }
        });
    }

    function actualizarPaginacion(totalPaginas, paginaActual, categoria) {
        paginationContainer.empty();
        var paginationHtml = '<ul class="pagination pagination-lg justify-content-end">';
        for (var i = 1; i <= totalPaginas; i++) {
            var activeClass = i === paginaActual ? 'active' : '';
            var textColorClass = i === paginaActual ? 'text-white' : 'text-danger'; 
        
            paginationHtml += `<li class="page-item ${activeClass}"><a class="page-link rounded-0 mr-3 shadow-sm border-top-0 border-left-0 ${textColorClass}" href="#" data-pagina="${i}" data-categoria="${categoria}">${i}</a></li>`;
        }
        
        paginationHtml += '</ul>';
        paginationContainer.html(paginationHtml);
        paginationContainer.off('click', 'a');
        paginationContainer.on('click', 'a', function (e) {
            e.preventDefault();
            var paginaSeleccionada = $(this).data('pagina');
            cargarProductos(paginaSeleccionada, categoria);
        });
    }
        
    cargarProductos(1);


 
    
    
});
$(document).on('click', 'a#swdetalle', function(e) {
    e.preventDefault();
    var idProducto = $(this).data('id-producto');
    window.location.href = 'shop-single.html?id=' + idProducto;
});
