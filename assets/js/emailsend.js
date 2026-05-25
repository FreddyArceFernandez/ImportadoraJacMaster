function sendEmail() {
    

    var formData = $("#formemail").serialize();

    $.ajax({
        type: "POST",
        url: "../php/sendEmail.php",
        data: formData,
        dataType: "json", 
        success: function(response) {
            $("#messageR").show();
            if (response.status === 'success') {
                $("#messageC").html('<div class="card-body bg-success text-white">' + response.message + '</div>');
                $("#formemail")[0].reset();
            } else {
                $("#messageC").html('<div class="card-body bg-danger text-white">' + response.message + '</div>');
            }
        },
        error: function(error) {
            $("#messageC").html('<div class="card-body bg-danger text-white">Error al enviar el correo, contacte con el Administrador</div>');
        }
    });
}
