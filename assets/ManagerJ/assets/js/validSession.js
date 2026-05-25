document.addEventListener('DOMContentLoaded', function() {
    fetch('./php/validSessionu.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'authenticated') {
                window.location.href = 'dashadmin.php';
            } else {
                window.location.href = './login_admin.html';
                console.log('Usuario no autenticado');
            }
        })
        
    $("#logout").on("click", function () {
        $.ajax({
            url: './php/validSessionu.php',
            type: 'GET',
            dataType: 'json',
            data: { logoutbtn: 'Logout' }, 
            success: function (data) {
                if (data.status === 'authenticated') {
                } else {
                    window.location.href = './login_admin.html';
                }
            },
            error: function (error) {
                console.log('Error al cerrar sesión:', error);
            }
        });
    });
});
