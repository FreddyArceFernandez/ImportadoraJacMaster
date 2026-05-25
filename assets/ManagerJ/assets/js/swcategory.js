$(document).ready(function () {


    
    $('#categorydata').DataTable({
        // Configuración de DataTables para categoría
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
            url: 'assets/php/category.php?action=show',
            
        },
        'columns': [
            { data: 'category_name' },
            { data: 'opciones' }
        ]
    });

    $('#branddata').DataTable({
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
            url: 'assets/php/category.php?action=showbrand',
        
           
        },
        'columns': [
            
            { data: 'brand_name' },
            { data: 'descripcion'   },
            { data: 'imagenes' },
            { data: 'opciones' }
         
        ]
        
        
    });
    



    $("#formnewcategory").submit(function (event) {
        event.preventDefault();
    
        var formData = new FormData(this);
        $.ajax({
            url: "assets/php/category.php?action=createcategory",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                var responseData = JSON.parse(response);
    
                if (responseData.messageprocedurecat) {
                    $('#messageprocedurecat').html('<div class="alert alert-success width=100%">' + responseData.message + '</div>');
                    reloadDataTable();
                } else if (responseData.messageprocedurecaterror) {
                    var errorcard = '<div class="card bg-danger text-white shadow">' +
                        '<div class="card-body">' +
                        responseData.message +
                        '</div>' +
                        '</div>';
    
                    $('#messageprocedurecat').html(errorcard);
                    reloadDataTable();
                }
    
                // Solo cierra el modal después de procesar la respuesta
                $('#formnewcategory').modal('hide');
            },
            error: function (error) {
                console.log(error);
                alert("Error al guardar datos");
            }
        });
    });
    

    
    // Agrega un evento de clic a los botones de eliminación
    $(document).on('click', '.delete-btn', function () {
        var category_id = $(this).data('category-id');
        deletecategory(category_id);
    });
    function deletecategory(id_cats) {
        // Mostrar el modal de confirmación
        $('#confirmDeleteModal').modal('show');
    
        // Configurar el evento clic del botón de confirmación en el modal
        $('#confirmDeleteBtn').off('click').on('click', function () {
            // Realizar la solicitud AJAX para eliminar la categoría
            $.ajax({
                type: 'POST',
                url: 'assets/php/category.php?action=deletecategory',
                data: { id_cats: id_cats },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        reloadDataTable(); 
                        $('#deleteCategoryMessage').html('<div class="alert alert-success width=100%">' + response.message + '</div>');
                    } else {
                        $('#deleteCategoryMessage').html('<div class="alert alert-danger width=100%">' + response.message + '</div>');
                    }
                },
                error: function (xhr, status, error) {
                    $('#deleteCategoryMessage').html('<div class="alert alert-danger width=100%">Error en la solicitud AJAX: ' + error + '</div>');
                }
            });
            $('#confirmDeleteModal').modal('hide');
        });
    }
    
    // Función para recargar la tabla
    function reloadDataTable() {
        $('#categorydata').DataTable().ajax.reload();
    }
    
    
    
    


    $("#formnewbrand").submit(function (event) {
        event.preventDefault();
    
        var formData = new FormData(this);
        var fileInput = document.getElementById('image');
        var files = fileInput.files;

        // Iterar sobre los archivos y agregarlos al FormData
        for (var i = 0; i < files.length; i++) {
            formData.append('image[]', files[i]);
        }
        $.ajax({
            url: "assets/php/category.php?action=createbrand",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                var responseData = JSON.parse(response);
    
                if (responseData.messageprocedurecat) {
                    var successCard = '<div class="card bg-success text-white shadow">' +
                                        '<div class="card-body">' +
                                            responseData.message +                                        
                                        '</div>' +
                                      '</div>';
                    $('#messageprocedurecat').html(successCard);
                    setTimeout(function () {
                        $('#messageprocedurecat').empty();
                        location.reload();
                    }, 3000);
                }
                else if (responseData.messageprocedurecaterror) {
    
                    var errorcard = '<div class="card bg-danger text-white shadow">' +
                                        '<div class="card-body">' +
                                            responseData.message +                                        
                                        '</div>' +
                                      '</div>';
    
                    $('#messageprocedurecat').html(errorcard);
                    setTimeout(function () {
                        $('#messageprocedurecat').empty();
                        location.reload();
                    }, 3000);
                }
            },
            error: function (error) {
                console.log(error);
                alert("Error al guardar datos");
            }
        });
    });
    $('#formnewbrand').on('show.bs.modal', function () {
        // Realizar una solicitud AJAX para obtener las categorías
        $.ajax({
            url: "assets/php/category.php?action=obtaincategory",
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                $('#category').empty();
                $.each(data, function (index, category) {
                    $('#category').append('<option value="' + category.category_id + '">' + category.category_name + '</option>');
                });
            },
            error: function (error) {
                console.error('Error al cargar las categorías:', error);
            }
        });
    });
    function deletebrand(brand_id_delete) {
        $.ajax({
            type: 'POST',
            url: './php/categoria_admin.php?action=deletebrand',
            data: { brand_id_delete: brand_id_delete },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    location.reload();
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function(xhr, status, error) {
                showAlert('error', 'Error en la solicitud AJAX: ' + error);
            }
        });
    }
    


    



    
});
