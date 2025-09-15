@php
$footerData = Helpers::footer_();
@endphp
<!--Footer-->
<footer class="footer footer-2">
    <div class="footer-middle">
        <div class="container">
            <div class="row">

                <div class="col-sm-12 col-lg-6">
                    <div class="widget widget-about">
                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                <img src="{{ URL::asset('imagenes/capre_login_white.svg') }}" style="height: 4rem;" alt="Logo Capre">

                                <h4 class="widget-title mt-2" style="margin-bottom: 1rem;">Sobre la empresa</h4>
                                <p class="text-white" style="margin-bottom: 5px;">
                                    {!! (count($footerData)!=0?str_replace("\n", "<br />", Str::limit($footerData[0]->sobre_la_empresa, 150) ):'')!!}
                                </p>

                            </div>
                            <div class="col-sm-6 col-md-6">
                                <span class="widget-about-title">¿Tienes alguna pregunta? Llámanos 24/7</span>
                                <div style="text-align: center;justify-self: center;">
                                    <a href="tel:{{ $footerData[0]->contacto_telefono }}">+51 {{ $footerData[0]->contacto_telefono }}</a>
                                    <a href="/web_libro_reclamos">
                                        <img src="{{asset('imagenes/libro_reclamos.png')}}" alt="Librode Reclamos" class="mt-1">
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-sm-4 col-lg-2">
                    <div class="widget">
                        <h4 class="widget-title">Información</h4>
                        <ul class="widget-list">
                            <li>
                                <i class="fa fa-angle-right"></i>
                                <a href="/web_servicio_cliente" target="_blank" class="ml-1">Servicio al cliente</a>
                            </li>
                            <li>
                                <i class="fa fa-angle-right"></i>
                                <a href="/web_terminos_condiciones" class="ml-1" target="_blank">Terminos & Condiciones</a>
                            </li>
                            <li>
                                <i class="fa fa-angle-right"></i>
                                <a href="/web_politica_privacidad" class="ml-1" target="_blank">Política de privacidad</a>
                            </li>
                            <li>
                                <i class="fa fa-angle-right"></i>
                                <a href="/web_delivery_informacion" target="_blank" class="ml-1">Delivery Information</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-sm-4 col-lg-2">
                    <div class="widget">
                        <h4 class="widget-title">Nuestros Horarios</h4>
                        <ul class="widget-list">
                            <li>
                                {!! (count($footerData)!=0?str_replace("\n", "<br />", $footerData[0]->nuestros_horarios):'')!!}
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-sm-4 col-lg-2">
                    <div class="widget">
                        <h4 class="widget-title">Contáctenos</h4>
                        <ul class="widget-list">
                            <li> <i class="fa-solid fa-location-dot mr-2"></i><a href="#" class="ml-1">{{ $footerData[0]->contacto_direccion }}</a></li>
                            <li><i class="fa-solid fa-phone mr-2"></i><a href="#" class="ml-1">{{ $footerData[0]->contacto_telefono }}</a></li>
                            <li><i class="fa-solid fa-envelope mr-2"></i><a href="#" class="ml-1">{{ $footerData[0]->contacto_email }}</a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p class="footer-copyright text-white">Copyright © <span id="current-year"></span> Capre Perú Store. All Rights Reserved.</p>
            <ul class="footer-menu">
                <li><a href="#">Terms Of Use</a></li>
                <li><a href="#">All Rights Reserved. © <span id="current-year-footer"></span></a></li>
            </ul>
            <div class="social-icons social-icons-color">
                <span class="social-label">Social Media</span>
                <ul class="social-links clsRedesSocialesAlign">
                    @isset($footerData[0]->red_social_facebook)
                    <li><a href="{{ $footerData[0]->red_social_facebook }}" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                    @endisset

                    @isset($footerData[0]->red_social_twitter)
                    <li><a href="{{ $footerData[0]->red_social_twitter }}" title="Twitter" target="_blank"><i class="fab fa-twitter"></i></a></li>
                    @endisset

                    @isset($footerData[0]->red_social_instagram)
                    <li><a href="{{ $footerData[0]->red_social_instagram }}" title="Instagram" target="_blank"><i class="fab fa-instagram"></i></a></li>
                    @endisset

                    @isset($footerData[0]->red_social_linkedin)
                    <li><a href="{{ $footerData[0]->red_social_linkedin }}" title="Linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                    @endisset

                    @isset($footerData[0]->red_social_youtobe)
                    <li><a href="{{ $footerData[0]->red_social_youtobe }}" title="Youtube" target="_blank"><i class="fab fa-youtube"></i></a></li>
                    @endisset
                </ul>
            </div>
        </div>
</footer>

<a href="https://wa.me/{{$footerData[0]->contacto_telefono}}?text=Bienvenidos a Capre, ¿Necesito asesoramiento o consultar?" target="_blank" class="whatsapp-btn">
    <i class="mdi mdi-whatsapp"></i>
</a>

<!-- Modal de Terminos y Condiciones -->
<div class="modal fade" id="IdOpenModalDocument" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div id="idBodyDocument"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function operModalDocument(id_footer_document) {
        axios.get('/web_terminos', {
                params: {
                    id_footer_document: id_footer_document // Los parámetros van en el objeto 'params'
                }
            })
            .then(function(response) {
                document.getElementById('idBodyDocument').innerHTML = response.data;
                $('#IdOpenModalDocument').modal('show');
            })
            .catch(function(error) {
                console.error('There was an error:', error);
            });
    }
</script>

<script>
    // Obtiene el elemento donde se mostrará el año en el párrafo
    const currentYearEl = document.getElementById('current-year');
    // Obtiene el elemento donde se mostrará el año en el menú
    const currentYearFooterEl = document.getElementById('current-year-footer');

    // Crea una nueva instancia de la fecha
    const today = new Date();
    // Obtiene el año actual
    const year = today.getFullYear();

    // Si el elemento existe, inserta el año en el HTML
    if (currentYearEl) {
        currentYearEl.textContent = year;
    }
    // Si el otro elemento existe, inserta el año también
    if (currentYearFooterEl) {
        currentYearFooterEl.textContent = year;
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('.ajax-sub-form');

        forms.forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');

                // Mostrar loader en el botón
                const originalBtnText = submitBtn.innerHTML;
                submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Procesando...
            `;
                submitBtn.disabled = true;

                try {
                    const formDataObj = Object.fromEntries(formData.entries());

                    const response = await axios.post(this.action, formDataObj, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    });

                    if (response.data.success) {
                        // Mostrar modal de éxito
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: response.data.message,
                            timer: 3000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });

                        this.reset();
                    } else {
                        // Construir mensaje de error
                        let errorMessage = '';
                        for (const error in response.data.errors) {
                            errorMessage += `${response.data.errors[error]}<br>`;
                        }

                        // Mostrar modal de error
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            html: errorMessage,
                            confirmButtonText: 'Entendido'
                        });
                    }
                } catch (error) {
                    let errorMessage = 'Ocurrió un error. Por favor intenta nuevamente.';

                    if (error.response && error.response.status === 422) {
                        errorMessage = '';
                        const errors = error.response.data.errors;
                        for (const key in errors) {
                            errorMessage += `${errors[key]}<br>`;
                        }
                    }

                    // Mostrar modal de error
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        html: errorMessage || 'Ocurrió un error. Por favor intenta nuevamente.',
                        confirmButtonText: 'Entendido'
                    });
                } finally {
                    // Restaurar botón
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                }
            });
        });
    });
</script>


@endpush