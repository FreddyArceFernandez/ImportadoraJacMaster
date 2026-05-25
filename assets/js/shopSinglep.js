$(document).ready(function () {
    const urlParams = new URLSearchParams(window.location.search);
    const idProducto = urlParams.get('id');
    var productosContainer = $('#carousel-related-product');

    if (idProducto) {
       
        $.ajax({
            url: '../php/productoSingle_op.php',
            type: 'GET',
            dataType: 'json',
            data: { id: idProducto },
            success: function (data) {
               
                $('#product-image').attr('src', data.imagen);
                $('#product-name').text(data.producto);
                $('#product-marc').text(data.marca);
                $('#product-detail').text(data.descripcion);

                $.ajax({
                    url: '../php/productoSingle_op.php',
                    type: 'GET',
                    dataType: 'json',
                    data: { categoria_id: data.categoria_id },
                    success: function (data) {
                        actualizarCarruselSlick(data);
                        productosContainer.slick({
                            infinite: true,
                            arrows: false,
                            slidesToShow: 4,
                            slidesToScroll: 3,
                            dots: true,
                            responsive: [{
                                breakpoint: 1024,
                                settings: {
                                    slidesToShow: 3,
                                    slidesToScroll: 3
                                }
                            },
                            {
                                breakpoint: 600,
                                settings: {
                                    slidesToShow: 2,
                                    slidesToScroll: 3
                                }
                            },
                            {
                                breakpoint: 480,
                                settings: {
                                    slidesToShow: 2,
                                    slidesToScroll: 3
                                }
                            }]
                        });
                    },
                    error: function (error) {
                        console.log('Error al cargar productos relacionados:', error);
                    }
                });
            }
        });
    }

    function actualizarCarruselSlick(data) {
        productosContainer.empty();

        $.each(data, function (index, producto) {
            var productHtml = `
                <div class="product-item">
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
                            <a id="swdetalle" data-id-producto="${producto.producto_id}" href="#" class="h3 text-decoration-none">${producto.producto}</a>
                        </div>
                    </div>
                </div>`;
            
            productosContainer.append(productHtml);
        });
    }
});


$(document).on('click', 'a#swdetalle', function(e) {
    e.preventDefault();
    var idProducto = $(this).data('id-producto');
    window.location.href = 'shop-single.html?id=' + idProducto;
    
});

var cotizarBtn = document.getElementById('cotizarBtn');
var cantidadElement = document.getElementById('var-value');
var productNameElement = document.getElementById('product-name');

var cotizarBtn = document.getElementById('cotizarBtn');
var cantidadElement = document.getElementById('var-value');
var productNameElement = document.getElementById('product-name');

cotizarBtn.addEventListener('click', function () {
    var Cant_prod = cantidadElement.innerText;
    var producto = productNameElement.innerText;
    var mensaje = 'Hola,%20estoy%20interesado%20en%20cotizar%20' + Cant_prod + ' ' + producto + '.%20¿Puede%20proporcionarme%20más%20información?';
    var whatsappURL = 'https://api.whatsapp.com/send?phone=59169499844&text=' + mensaje;

    console.log(mensaje);
    window.location.href = whatsappURL;
});








