$("#changePasswordForm").submit(function (event) {
    event.preventDefault();
        if ($('#newPassword').val() !== $('#confirmPassword').val()) {
            message="Las contraseñas no coinciden";
            messagecont(message);
        } else {
            var formData = new FormData(this);
            formData.append('changePasswordBtn', '1');
            $.ajax({
                type: 'POST',
                url: './php/password_cg.php', 
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    if (response == 'success') {
                        message= "Contraseña cambiada correctamente";
                        messagecont(message);
                        setTimeout(function () {
                        
                        location.reload();
                        }, 2000);
                    } else {
                        message= "Error al cambiar la contraseña, la contraseña actual no es correcta";
                        messagecont(message);
                    }
                }
            })
        }
        function messagecont(message)
        {
            var successCard = '<div class="card bg-danger text-white shadow">' +
            '<div class="card-body">' +
            message +                                        
            '</div>' +
          '</div>';
            $('#MensajeContainer').html(successCard);
        }
        
});

$("#ctnewperson").submit(function (event) {
    event.preventDefault();
        var newPassword = $('#newPassword').val();
        var confirmPassword = $('#confirmPassword').val();
       
        if (newPassword !== confirmPassword) {
            message = 'Las contraseñas no coinciden';
            messagecont(message);
        } else {
            var formData = new FormData(this);
            formData.append('createUserBtn', '1');
            $.ajax({
                type: 'POST',
                url: './php/password_cg.php', 
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    if(response=='user_exists')
                    {
                        message = "El usuario ya existe";
                        messagecont(message);
                    }
                    else if (response == 'success') {
                        message = "Usuario creado correctamente";
                        messagecont(message);
                        setTimeout(function () {
                        
                        location.reload();
                        }, 2000);
                        
                    } else {
                       message= "Error al crear el usuario, contacte con el Administrador";
                       messagecont(message);
                    }
                }
            });
        }
        function messagecont(message)
        {
            var successCard = '<div class="card bg-danger text-white shadow">' +
            '<div class="card-body">' +
            message +                                        
            '</div>' +
          '</div>';
            $('#MensajeContainer').html(successCard);
        }
});