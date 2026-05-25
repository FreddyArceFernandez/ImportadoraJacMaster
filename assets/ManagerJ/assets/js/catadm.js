$(document).ready(function () {
    $('#tbcategoria').DataTable({
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
            url: "assets/php/catadm.php?action=swcat"
        },
        'columns': [
            { data: 'categoria' },
            { data: 'imagen' },
            { data: 'botones' }

        ]
    });



});
$('.btn-newcategory').click(function () {
    $('#newcategory').modal('show');
});
$("#formnewcategory").submit(function (event) {
    event.preventDefault();
    var formData = new FormData(this);
    $.ajax({

        url: "assets/php/catadm.php?action=addcat",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            var responseData = JSON.parse(response);
            if (responseData.messageprocedurecat) {
                $('#newcategory').modal('hide');
                var successCard = '<div class="alert alert-success alert-dismissible fade show" role="alert">' +

                    responseData.message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>';
                $('#messageprocedurecat').html(successCard);


                reloadDataTable();
            }
            else if (responseData.messageprocedurecaterror) {

                var errorcard = '<div class="alert alert-success alert-dismissible fade show" role="alert">' +

                    responseData.message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>';

                $('#messageError').html(errorcard);
            }

        },
        error: function (error) {
            console.log(error);
            alert("Error al guardar datos");
        }
    });
});






$("#Formulariomodificacion").submit(function (event) {
    event.preventDefault();

    var formData = new FormData(this);
    $.ajax({
        url: 'assets/php/catadm.php?action=editcat',
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            var responseData = JSON.parse(response);

            if (responseData.messageprocedurecatedit) {
                $('#modificarcategoria').modal('hide');

                var successCard = '<div class="alert alert-success alert-dismissible fade show" role="alert">' +

                    responseData.message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>';
                $('#messageprocedurecat').html(successCard);

                reloadDataTable();
            }
            else if (responseData.messageprocedurecatediterror) {
                $('#modificarcategoria').modal('hide');
                var successCard = '<div class="alert alert-success alert-dismissible fade show" role="alert">' +

                    responseData.message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>';
                $('#messageprocedurecat').html(successCard);


            }
        },
        error: function (error) {
            console.log(error);
            alert("Error al guardar datos");
        }
    });
});

$('.btn-swmodcategory').click(function () {
    $('#modificarcategoria').modal('show');
});
$("#modificarcategoria").on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var categoria_id = button.data('categoria-id');
    $.ajax({
        
        type: 'GET',
        url: 'assets/php/catadm.php?action=updatecat',
        data: { categoria_id: categoria_id },
        dataType: 'json',
        success: function (response) {
            $('#categoria_id').val(categoria_id);
            $('#categoria').val(response.categoria);
            $('#imagen-actual').html(response.imagen);
        },
        error: function (xhr, status, error) {
            console.error('Error en la solicitud AJAX:', status, error);
        }
    });
});
function deleteCategoria(categoria_id_delete) {
    $.ajax({
        type: 'POST',
        url: 'assets/php/catadm.php?action=delcat',
        data: { delete_button: true, categoria_id_delete: categoria_id_delete },
        dataType: 'json',
        success: function (response) {
            if (response.messageprocedurecatsuccess) {
                reloadDataTable();
                var successCard = '<div class="alert alert-success alert-dismissible fade show" role="alert">' +

                    responseData.message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>';

                $('#messageprocedurecat').html(successCard);
            } else {
                var errorCard = '<div class="card bg-danger text-white shadow">' +
                    '<div class="card-body">' +
                    response.message +
                    '</div>' +
                    '</div>';
                $('#messageprocedurecat').html(errorCard);
            }
        },
        error: function (xhr, status, error) {
            showAlert('error', 'Error en la solicitud AJAX: ' + error);
        }
    });
}


function showAlert(type, message) {
    // Mostrar el mensaje en el modal
    $('#modalBody').html('<div class="alert alert-' + type + '" role="alert">' + message + '</div>');
    $('#respuestaModal').modal('show');
}
function reloadDataTable() {
    $('#tbcategoria').DataTable().ajax.reload();
}
$('#closeMessage').click(function () {
    $('#messageprocedurecat').html('');
});

$('#close-modal').click(function () {
    $('#newcategory').modal('hide');
});
$('#closenewcatmod').click(function (){
    $('#newcategory').modal('hide');
})/*
document.getElementById("closenewcatmod").addEventListener("click",function()
{
$('newcategory').modal('hide');
});*/