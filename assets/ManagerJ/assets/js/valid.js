$('#loginForm').submit(function (event) {
    event.preventDefault();

    var formData = new FormData(this);
    formData.append('loginbutton', '1');
    $.ajax({
        url: './php/login.php',
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            var responseData = JSON.parse(response);
            if (responseData.messageprocedurelog) {
                window.location.href ="./dashadmin.html"
            }
           else {
            
                var successCard = '<div class="card bg-danger text-white shadow">' +
                                    '<div class="card-body">' +
                                    responseData.message +                                        
                                    '</div>' +
                                  '</div>';
                $('#MensajeContainer').html(successCard);
            }
           
        }
    });
});

