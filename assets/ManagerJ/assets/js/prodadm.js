$(document).ready(function () {

    $('#tableproduct').DataTable({
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
            url: 'assets/php/prodadm.php?action=sw_prod',

        },
        'columns': [
            { data: 'producto' },
            { data: 'categoria' },
            { data: 'marca' },
            { data: 'descripcion' },
            { data: 'imagen' },
            { data: 'botones' },

        ]


    });

});
/*
$('#newproduct').on('click', function)
{
    
}*/


$('#newproduct').on('show.bs.modal', function () {

    var categoria_id = button.data('categoria-id');
    $.ajax({
        url: 'assets/php/productos_admin.php?action=back_cat',
        type: 'GET',
        data: { categoria_id: categoria_id },
        dataType: 'json',
        success: function (data) {
            var select = $('#categoria');
            select.empty();
            $.each(data, function (index, categoria) {
                select.append('<option value="' + categoria.categoria_id + '">' + categoria.categoria + '</option>');
            });
        },
        error: function (error) {
            console.log('Error al obtener categorías:', error);
        }
    });
});


$("#FormnewProduct").submit(function (event) {
    event.preventDefault();

    var formData = new FormData(this);
    $.ajax({
        url: "assets/php/productos_admin.php?action=sv_prod",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            var responseData = JSON.parse(response);
            if (responseData.messageprocedure) {
                var successCard = '<div class="card bg-success text-white shadow">' +
                    '<div class="card-body">' +
                    responseData.message +
                    '</div>' +
                    '</div>';

                $('#mensajeDeExito').html(successCard);

            }
            if (responseData.messageprocedureerror) {
                var successCard = '<div class="card bg-success text-white shadow">' +
                    '<div class="card-body">' +
                    responseData.message +
                    '</div>' +
                    '</div>';
                $('#mensajeDeExito').html(successCard);

            }
        },
        error: function (error) {
            alert("Error al guardar datos");
        }
    });
});

$('#modifproducto').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var producto_id = button.data('producto-id');
    $.ajax({
        type: 'GET',
        url: 'assets/php/productos_admin.php?action=modsw_prod',
        data: { producto_id: producto_id },
        success: function (response) {

            try {
                var data = JSON.parse(response);

                $('#producto_id').val(producto_id);
                $('#productomod').val(data.producto.producto);
                var categoriaSelect = $('#categoriamod');
                categoriaSelect.empty();
                for (var i = 0; i < data.categorias.length; i++) {
                    var categoria = data.categorias[i];
                    var option = $('<option>').val(categoria.categoria_id).text(categoria.categoria);
                    categoriaSelect.append(option);
                }
                categoriaSelect.val(data.producto.categoria_id);

                $('#marcamod').val(data.producto.marca);
                $('#descripcionmod').val(data.producto.descripcion);

            } catch (error) {
                console.error('Error al parsear la respuesta JSON:', error);
            }
        },
        error: function (xhr, status, error) {
            console.error('Error en la solicitud AJAX:', status, error);
        }
    });
});


$("#editproducto").submit(function (event) {
    event.preventDefault();

    var formData = new FormData(this);
    formData.append('modproductobtn', '1');

    $.ajax({
        url: 'assets/php/productos_admin.php',
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            var responseData = JSON.parse(response);

            if (responseData.messageprocedureedit) {
                var successCard = '<div class="card bg-success text-white shadow">' +
                    '<div class="card-body">' +
                    responseData.message +
                    '</div>' +
                    '</div>';
                $('#MensajeEdit').html(successCard);

            }
            else if (responseData.messageprocedureediterror) {
                var successCard = '<div class="card bg-danger text-white shadow">' +
                    '<div class="card-body">' +
                    responseData.message +
                    '</div>' +
                    '</div>';
                $('#MensajeEdit').html(successCard);

            }

        },
        error: function (error) {
            alert("Error al guardar datos");
        }
    });
});




