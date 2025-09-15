$(function () {
    function aplicarResponsive() {
        if ($(window).width() > 768) {
            // Código para pantallas grandes
            $(".clsShopDetallProductoSider").addClass("slide-track");
        } else {
            // Código para móviles: quitar cambios si es necesario
            $(".clsShopDetallProductoSider").removeClass("slide-track");
            $('.clsShopDetallProductoSider').removeAttr('style');
        }
    }
    aplicarResponsive(); // Llamar al cargar la página

    $(window).resize(function () {
        aplicarResponsive(); // Llamar al cambiar tamaño de ventana
    });

    var $cart = $('.slide-track'),
        $cartOffset = $('.sider').offset().top,
        $cartHeight = $cart.outerHeight(),
        $win = $(window),
        $footer = $('footer'),
        $footerOffset = $('footer').offset().top;

    $win.scroll(function (e) {
        var $scrollTop = $win.scrollTop();
        if ($scrollTop >= $cartOffset) {
            $cart.css({
                position: 'fixed',
                top: '5rem',
                marginRight: '5rem',
                heigth: '35rem'

            });
        } else if ($cart.css('position') === 'fixed') {
            $cart.css({
                position: '',
                marginRight: '0',

            });
        }
        if ($scrollTop >= $footerOffset - $cartHeight) {
            $cart.css({
                position: '',
                bottom: '0',
                top: '',
                marginRight: '5rem',
            });
        }
    });
});


let btnImagenPrecio = document.querySelectorAll('.btnImagenPrecio');
btnImagenPrecio.forEach(element => {
    element.addEventListener('click', function () {
        let txtCodigo = document.querySelector('#txtCodigo');
        let txtPrecio = document.querySelector('#txtPrecio') || 0;
        let codigo_producto = document.querySelector('#codigo_producto');
        let txtDescripcion = document.querySelector('#txtDescripcion');
        let txtTitulo = document.querySelector('#txtTitulo');


        txtPrecio.innerHTML = element.getAttribute('isPrecio');
        codigo_producto.value = element.getAttribute('isCodigoProducto');
        txtCodigo.innerHTML = element.getAttribute('isCodigoProducto');
        txtDescripcion.innerHTML = element.getAttribute('isDescripcion');
        txtTitulo.innerHTML = element.getAttribute('isTitulo');

        const rating = element.getAttribute('isCantidadEstrellas') || 0;
        // ...otros campos...
        const label = `${parseFloat(rating).toFixed(1)} Vendido por Capre. <span style="margin-left:10px;color:#1976d2;cursor:pointer;" title="¡Disponible en stock!"><i class="fas fa-info-circle"></i></span>`;
        renderStarRating(rating, label, '#txtEstrellas');

    });
});


function renderStarRating(rating, label, containerSelector) {
    rating = parseFloat(rating) || 0;
    const fullStars = Math.floor(rating);
    const halfStar = (rating - fullStars) >= 0.5 ? 1 : 0;
    const emptyStars = 5 - fullStars - halfStar;

    let html = '<div class="product-rating">';
    // Estrellas llenas
    for (let i = 0; i < fullStars; i++) {
        html += '<i class="fas fa-star text-warning"></i>';
    }
    // Media estrella
    if (halfStar) {
        html += '<i class="fas fa-star-half-alt text-warning"></i>';
    }
    // Estrellas vacías
    for (let i = 0; i < emptyStars; i++) {
        html += '<i class="far fa-star"></i>';
    }
    // Label/texto
    if (label) {
        html += `<span class="icon-tooltip">${label}</span>`;
    }
    html += '</div>';

    // Inserta el HTML en el contenedor
    document.querySelector(containerSelector).innerHTML = html;
}

//OPERACIONES:CREAR, ACTUALIZAR Y ELIMINAR
$('#formAgragarProducto').on('submit', function (e) {
    e.preventDefault();
    let formData = new FormData(this);
    formData.append('codigo_producto', $('#codigo_producto').val());
    formData.append('cantidad', $('#txt_cantidad').val());
    axios.post('/web_shopDetail_agragar',
        formData, {
        headers: {
            'Content-Type': 'multipart/form-data'
        }
    }
    ).then(function (response) {

        if (response.data.status == "error") {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: response.data.message,
            })
        } else {

            $('.clsShopDetallProductoSider').css('z-index', '99');

            $('#idOpenModalDetalle').modal(true)
            $('.clsDescripcion_CountCart').text(response.data.result["descripcion_cantidad"]) //cantidad
            $('.clsDescripcion_Precio').text(response.data.result["descripcion_precio"]) //Precio
            $('.clsDescripcion_Nombre').text(response.data.result["descripcion_nombre"]) //Nombre
            $('#idDescripcion_Imagen').attr('src', '../' + response.data.result["descripcion_imagen"]);
            // $('.clsDescripcion_SubTotal').text(response.data.result["descripcion_total"]) //Nombre

            $('.clsDetalle_CountCart').text(response.data.result["detalle_cantidad"]) //cantidad

            $('#txt_cantidad').val(1)

            $('.clsDescripcion_SubTotal').text(response.data.result["descripcion_t_subtotal"]) //Nombre
            $('.clsDescripcion_Igv').text('S/' + response.data.result["descripcion_t_igv"]) //Nombre
            $('.clsDetalle_Total').text('S/' + response.data.result["descripcion_t_total"]) //cantidad



            updateDiv()
        }

    }).catch(function () {
        console.log('FAILURE!!');
    });

});

// Manejar el clic en Compra Rápida
$('.clsComprarRapido').on('click', function (e) {
    e.preventDefault();
    // Disparar el evento submit del formulario
    let formData = new FormData();
    formData.append('codigo_producto', $('#codigo_producto').val());
    formData.append('cantidad', $('#txt_cantidad').val());
    axios.post('/web_shopDetail_agragar',
        formData, {
        headers: {
            'Content-Type': 'multipart/form-data'
        }
    }
    ).then(function (response) {
        window.location.href = '/web_checkout/index';
    }).catch(function () {
        console.log('FAILURE!!');
    })
});


function updateDiv() {
    $("#idActualizarDivMenuHeader").load(window.location.href + " #idActualizarDivMenuHeader");
}

$(document).ready(function () {
    const $thumbWrapper = $('.rounded-thumbs-wrapper');
    const $thumbItems = $('.rounded-thumb');
    const thumbHeight = $thumbItems.outerHeight(true);
    const wrapperHeight = $thumbWrapper.height();
    const visibleThumbs = Math.floor(wrapperHeight / thumbHeight);
    let currentPosition = 0;

    // Cambiar imagen principal
    $thumbItems.click(function () {
        const largeSrc = $(this).data('large-src');
        $('#product-zoom').attr('src', largeSrc);
        $thumbItems.removeClass('active-thumb');
        $(this).addClass('active-thumb');
    });

    // Botón arriba
    $('.round-nav-up').click(function () {
        if (currentPosition > 0) {
            currentPosition--;
            $thumbWrapper.stop().animate({
                scrollTop: currentPosition * thumbHeight
            }, 300);
        }
    });

    // Botón abajo
    $('.round-nav-down').click(function () {
        const maxPosition = $thumbItems.length - visibleThumbs;
        if (currentPosition < maxPosition) {
            currentPosition++;
            $thumbWrapper.stop().animate({
                scrollTop: currentPosition * thumbHeight
            }, 300);
        }
    });
});


$(document).ready(function () {
    // Inicializar Select2 para mejores selects
    $('#txt_listar_distritos, #txt_listar_departamentos').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });

    // Función para cargar distritos (acepta el valor del departamento)
    function cargarDistritos(idDepartamento) {
        const $districtSelect = $('#txt_listar_distritos');

        if (!idDepartamento) {
            $districtSelect.prop('disabled', true).val('').trigger('change');
            return;
        }

        // Mostrar loading
        $districtSelect.prop('disabled', true);
        $districtSelect.html('<option value="">Cargando distritos...</option>');

        // Llamar API para obtener distritos
        $.ajax({
            url: `/web_calcular_envio/${idDepartamento}/lista_distritos`,
            method: 'GET',
            success: function (result) {
                let arrays = JSON.parse(result);
                let options = '<option value="" selected disabled>Seleccione...</option>';
                arrays.forEach(dataRow => {
                    options += `<option value="${dataRow.address_distrito}">${dataRow.address_distrito}</option>`;
                });
                $districtSelect.html(options).prop('disabled', false);
            },
            error: function () {
                showError('No se pudieron cargar los distritos');
                $districtSelect.html('<option value="" selected disabled>Error al cargar</option>');
            }
        });
    }

    // Evento change: Pasa el valor del select usando $(this).val()
    $('#txt_listar_departamentos').on('change', function () {
        cargarDistritos($(this).val());
    });

    // Ejecutar al cargar la página (si hay un valor seleccionado por defecto)
    const initialDepto = $('#txt_listar_departamentos').val();
    if (initialDepto) {
        cargarDistritos(initialDepto);
    }


    // Helper para loading state
    function toggleLoading(show) {
        if (show) {
            $('#calculateBtn').prop('disabled', true);
            $('#calculateBtn span').removeClass('d-none');
        } else {
            $('#calculateBtn').prop('disabled', false);
            $('#calculateBtn span').addClass('d-none');
        }
    }

    $('#formCalcularEnvio').on('submit', function (e) {
        e.preventDefault();

        if (!this.checkValidity()) {
            e.stopPropagation();
            this.classList.add('was-validated');
            return;
        }

        // Mostrar loading
        toggleLoading(true);
        // Reset resultados anteriores
        $('#shippingResults').addClass('d-none');
        $('#shippingResultsPlaceholder').removeClass('d-none');

        let formData = new FormData(this);
        formData.append('address_departamento', $('#txt_listar_departamentos').val() || null);
        formData.append('address_distrito', $('#txt_listar_distritos').val() || null);
        // Agregar el token CSRF
        axios.post('/web_calcular_envio/calcular_envio', formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            }
        })
            .then(function (response) {
                updateShippingResults(response.data);
                toggleLoading(false);
            })
            .catch(function (error) {
                console.error('Error:', error.response ? error.response.data : error);
                showError('Ocurrió un error al calcular el envío');
                toggleLoading(false);
            });
    });

    // Actualizar resultados
    function updateShippingResults(data) {
        console.log('%c [test]-321', 'font-size:13px; background:pink; color:#bf2c9f;', data)
        const distrito = data.distrito;
        const address_departamento = data.address_departamento;

        const pago_contra_entrega = data.pago_contra_entrega;
        const hora_regresiva = data.hora_regresiva;
        const hora_regresiva_descripcion = data.hora_regresiva_descripcion;

        const precio_envio = parseFloat(data.precio_envio);
        const contacto_direccion = data.contacto_direccion;

        // 
        // Actualizar UI
        let html = '';
         html += `${pago_contra_entrega ? `<p class="clsMensajePageAlEntrega mb-1">${pago_contra_entrega}</p>` : ""}`;

        if(hora_regresiva){
                   html += `
            ${hora_regresiva_descripcion ? `<div class="clsComprandoLasProximasHoras"><p>${hora_regresiva_descripcion}</p>` : ""}
             ${hora_regresiva ? `<span id="corte_tiempo_promocion">${hora_regresiva}</span></div>` : ""}
        `;
        }else{
        html += `
            ${hora_regresiva_descripcion ? `<p class="clsMensajeRetireAgencia mb-1">${hora_regresiva_descripcion}</p>` : ""}
        `;
        }

        if (distrito != null) {
            html += `<div class="shipping-section">
                    <div class="shipping-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <rect x="1" y="3" width="15" height="13" />
                            <polygon points="16,8 20,8 23,11 23,16 16,16 16,8" />
                            <circle cx="5.5" cy="18.5" r="2.5" />
                            <circle cx="18.5" cy="18.5" r="2.5" />
                        </svg>
                    </div>
                    <div class="shipping-content">
                        <h3 style="margin-bottom: -5px;">Envío a domicilio <span class="location costoEnvio">a ${distrito} por S/${precio_envio.toFixed(2)}</span>
                        </h3>
                    </div>
                </div>`;
        }
        let html_Lugar = '';
        let html_domicilio_empresa = '';

        html_Lugar += ` <div class="pickup-section">
                        <div class="pickup-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                                <line x1="8" y1="21" x2="16" y2="21" />
                                <line x1="12" y1="17" x2="12" y2="21" />
                            </svg>
                        </div>
                        <div class="pickup-content">
                            <h3>Recoge y paga el envío en la agencia <strong>Shalom</strong> <span class="location">${address_departamento} </span></h3>
                            <a href="https://agencias.shalom.pe/" class="location-link">Ver ubicaciones y horarios</a>
                        </div>
                    </div>`;
        html_Lugar += ` <div class="pickup-section">
                        <div class="pickup-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                                <line x1="8" y1="21" x2="16" y2="21" />
                                <line x1="12" y1="17" x2="12" y2="21" />
                            </svg>
                        </div>
                        <div class="pickup-content">
                            <h3>Recoge y paga el envío en la agencia <strong>Marvisur </strong> <span class="location">${address_departamento} </span></h3>
                            <a href="https://www.expresomarvisur.com/sucursales" class="location-link">Ver ubicaciones y horarios</a>
                        </div>
                    </div>`;

        html_domicilio_empresa += `<div class="shipping-section">
                    <div class="shipping-icon">
                      <svg xmlns="http://www.w3.org/2000/svg" height="25px" viewBox="0 0 24 24" id="map-marker-question"><path fill="#6563FF" d="M12.44,13.11,12.27,13a1,1,0,0,0-1.09.22.87.87,0,0,0-.22.32,1,1,0,0,0-.08.39,1,1,0,0,0,.08.38,1.07,1.07,0,0,0,.54.54,1,1,0,0,0,.38.08,1.09,1.09,0,0,0,.39-.08,1,1,0,0,0,.32-.22,1,1,0,0,0,0-1.41ZM11.88,6A2.75,2.75,0,0,0,9.5,7.32a1,1,0,1,0,1.73,1A.77.77,0,0,1,11.88,8a.75.75,0,1,1,0,1.5,1,1,0,1,0,0,2,2.75,2.75,0,1,0,0-5.5Zm8.58,3.68A8.5,8.5,0,0,0,7.3,3.36,8.56,8.56,0,0,0,3.54,9.63,8.46,8.46,0,0,0,6,16.46l5.3,5.31a1,1,0,0,0,1.42,0L18,16.46A8.46,8.46,0,0,0,20.46,9.63ZM16.6,15.05,12,19.65l-4.6-4.6A6.49,6.49,0,0,1,5.53,9.83,6.57,6.57,0,0,1,8.42,5a6.47,6.47,0,0,1,7.16,0,6.57,6.57,0,0,1,2.89,4.81A6.49,6.49,0,0,1,16.6,15.05Z"></path></svg>
                    </div>
                    <div class="shipping-content">
                        <h3 style="margin-bottom: -5px;">Retiro inmediato en <span class="location costoEnvio"> ${contacto_direccion}</span>
                        </h3>
                    </div>
                </div>`;

        $('.costoEnvio').html(html);

        if (data.hora_regresiva_descripcion !== 'Retírelo por shalom y marvisur') {
            $('.lugarEnvio').html(html_domicilio_empresa);

        } else {
            $('.lugarEnvio').html(html_Lugar);//Chalom
        }

        // Iniciar el contador si hay hora_regresiva
        if (hora_regresiva) {
            initCountdown(hora_regresiva);
        }
    }


    // Función para inicializar el contador
    function initCountdown(targetTimeStr) {
        // Limpiar intervalo previo si existe
        if (window.countdownInterval) {
            clearInterval(window.countdownInterval);
        }

        function updateCountdown() {
            const countdownElement = document.getElementById('corte_tiempo_promocion');
            if (!countdownElement) return;

            // Parsear la hora (soporta formatos como "3:00pm" o "15:00")
            let [time, modifier] = targetTimeStr.split(/(am|pm)/i);
            let [hours, minutes] = time.split(':').map(Number);

            // Convertir a formato 24h si es necesario
            if (modifier) {
                hours = modifier.toLowerCase() === 'pm' && hours < 12 ? hours + 12 : hours;
                hours = modifier.toLowerCase() === 'am' && hours === 12 ? 0 : hours;
            }

            // Configurar la hora objetivo
            const now = new Date();
            let targetTime = new Date();
            targetTime.setHours(hours, minutes || 0, 0, 0);

            // Si la hora ya pasó hoy, configurar para mañana
            if (targetTime <= now) {
                targetTime.setDate(targetTime.getDate() + 1);
            }

            // Calcular diferencia
            const diff = targetTime - now;
            const totalMinutes = Math.floor(diff / (1000 * 60));
            const hoursLeft = Math.floor(totalMinutes / 60);
            const minutesLeft = totalMinutes % 60;

            // Formatear el texto
            let countdownText = '';
            if (hoursLeft > 0) {
                countdownText += `${hoursLeft}h `;
            }
            countdownText += `${minutesLeft}m`;

            // Actualizar el elemento
            const countdownBadge = countdownElement.querySelector('.promo-countdown');
            if (countdownBadge) {
                //     countdownBadge.innerHTML = `
                //     <i class="fas fa-bolt" style="margin-right: 8px;"></i>
                //     <span>Termina en: ${countdownText}</span>
                // `;
                countdownBadge.innerHTML = `${countdownText}`;
            } else {
                countdownElement.innerHTML = `${countdownText}`;
                /*
                countdownElement.innerHTML = `
                <div class="promo-countdown" style="
                    background: linear-gradient(135deg, #ff5722, #ff9800);
                    color: white;
                    padding: 5px 12px;
                    border-radius: 20px;
                    font-weight: bold;
                    display: inline-flex;
                    align-items: center;
                    font-size: 11px;
                    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
                ">
                    <i class="fas fa-bolt" style="margin-right: 8px;"></i>
                    <span>Termina en: ${countdownText}</span>
                </div>
            `;*/


            }
        }

        // Ejecutar inmediatamente y luego cada 30 segundos
        updateCountdown();
        window.countdownInterval = setInterval(updateCountdown, 30000);
    }


    // Helper para mostrar errores
    function showError(message) {
        // Puedes usar Toast, SweetAlert o similar
        const toast = `<div class="toast show align-items-center text-white bg-danger position-fixed bottom-0 end-0 m-3" role="alert">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>`;

        $('body').append(toast);
        setTimeout(() => $('.toast').remove(), 5000);
    }

});