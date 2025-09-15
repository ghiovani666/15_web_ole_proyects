@extends('web.base')

<!-- Contenido en el Head de la pagina -->
@section('head_page')
<!-- extras here!!-->

@endsection
<!-- COOKIES AND POLICE : HEADER-->
@cookieconsentscripts
<!-- Contenido en el Body -->
@section('content')
<!-- Start All Title Box -->
@include('web.partials.breadcrumb')
<!-- End All Title Box -->
<?php
$footerData = Helpers::footer_();
?>

<style>
    .dropzone-area {
        padding: 1rem;
        position: relative;
        margin-top: 1rem;
        min-height: 16rem;
        display: flex;
        text-align: center;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        border: 2px dashed var(--primary);
        border-radius: 1rem;
        color: var(--primary);
        cursor: pointer;
    }

    .dropzone-area [type="file"] {
        cursor: pointer;
        position: absolute;
        opacity: 0;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .dropzone-area .file-upload-icon svg {
        height: 5rem;
        width: 5rem;
        margin-bottom: 0.5rem;
        stroke: var(--primary);
    }

    .dropzone--over {
        border-style: solid;
        background-color: var(--background);
    }

    .dropzone-actions {
        display: flex;
        justify-content: space-between;
        padding-top: 1.5rem;
        margin-top: 1.5rem;
        border-top: 1px solid var(--gray);
        gap: 1rem;
        flex-wrap: wrap;
    }

    .dropzone-actions button {
        flex-grow: 1;
        min-height: 3rem;
        font-size: 1.2rem;
    }

    .dropzone-actions button:hover {
        text-decoration: underline;
    }

    .dropzone-actions button[type='reset'] {
        background-color: transparent;
        border: 1px solid var(--gray);
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        color: var(--primary);
        cursor: pointer;
    }

    .custom-file-input::before {
        content: 'Seleccionar archivo';
        display: inline-block;
        background: #3bb77e;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 8px 16px;
        outline: none;
        white-space: nowrap;
        cursor: pointer;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
    }


    .file-name {
        font-size: 14px;
        margin-left: 10px;
        color: #555;
    }

    .clsAlinearLibroReclamos {
        display: flex;
        justify-content: center;
    }


    .btn-close-custom {
        background: none;
        border: none;
        padding: 0;
        color: inherit;
        opacity: 0.7;
        transition: opacity 0.3s;
        cursor: pointer;
        font-size: 1.25rem;
    }

    .btn-close-custom:hover {
        opacity: 1;
    }

    .alert {
        transition: opacity 0.5s ease-out;
    }

    .alert.hide {
        opacity: 0;
    }

    .alert-success {
        border-left: 5px solid #28a745;
    }

    .dropzone-actions {
        display: flow;
        margin-top: unset;
        border-top: unset;
    }

    /* // MENSAJE DEL RECLAMO ENVIADO CORRECTAMENTE */
    .alert a {
        color: rgb(0 0 0 / 70%);
    }

    .btn-outline-success:hover {
        color: #fff;
        background-color: #000000;
        border-color: #000000;
    }
</style>
<div class="container pt-2 clsAlinearLibroReclamos">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="title mb-1">Libro de reclamaciones</h2>
            <p class="mb-2">Por favor complete el siguiente formulario para registrar su queja o reclamo.</p>


            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-2" role="alert" id="errorAlert">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <strong><i class="fas fa-exclamation-circle me-2"></i>Error en el formulario:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close-custom" onclick="closeAlert('errorAlert')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            @endif


            @if(session('success_reclamo'))
            <div class="alert alert-success alert-dismissible fade show mb-2" role="alert" id="successAlert">
                <div class="clsReclamoPosicionar">

                    <div class="clsReclamoPosicionar">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <h6 class="clsReclamoPosicionarElTitulo">{{ session('numero_reclamo') }}</h6>
                    </div>
                    <button type="button" class="btn-close-custom" onclick="closeAlert('successAlert')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                @if(session('numero_reclamo'))
                <div class="clsReclamoPosicionar">
                    <span class="me-3" style="padding-left: 3.5rem;"><strong>Tu número de seguimiento es: {{ session('numero_reclamo') }}</strong></span>
                    <a href="#" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-search me-1"></i> Ver estado del reclamo
                    </a>
                </div>
                @endif

            </div>
            @endif






            <form action="{{ route('libro_reclamos.enviar') }}" class="contact-form mb-3 dropzone-box idRef6565" method="POST" enctype="multipart/form-data">
                @csrf
                <h3>1. Datos personales</h3>
                <div class="row">
                    <div class="col-sm-6">
                        <label for="document_type" class="sr-only">Tipo de documento</label>
                        <select class="form-control" id="document_type" name="document_type" required>
                            <option value="">Seleccione tipo de documento</option>
                            <option value="DNI">DNI</option>
                            <option value="RUC">RUC</option>
                            <option value="CE">Carnet de Extranjería</option>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label for="document_number" class="sr-only">Número de documento</label>
                        <input type="text" class="form-control" id="document_number" name="document_number" placeholder="Número de documento *" required>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-sm-12">
                        <label for="business_name" class="sr-only">Razón social</label>
                        <input type="text" class="form-control" id="business_name" name="business_name" placeholder="Razón social (opcional)">
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-sm-4">
                        <label for="first_name" class="sr-only">Nombres</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Nombres *" required>
                    </div>
                    <div class="col-sm-4">
                        <label for="last_name_father" class="sr-only">Apellido paterno</label>
                        <input type="text" class="form-control" id="last_name_father" name="last_name_father" placeholder="Apellido paterno *" required>
                    </div>
                    <div class="col-sm-4">
                        <label for="last_name_mother" class="sr-only">Apellido materno</label>
                        <input type="text" class="form-control" id="last_name_mother" name="last_name_mother" placeholder="Apellido materno">
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-sm-6">
                        <label for="phone" class="sr-only">Teléfono</label>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Teléfono *" required>
                    </div>
                    <div class="col-sm-6">
                        <label for="email" class="sr-only">Correo electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Correo electrónico *" required>
                    </div>
                </div>

                <h3 class="mt-3">2. Domicilio</h3>
                <div class="row">
                    <div class="col-sm-4">
                        <label for="department" class="sr-only">Departamento</label>
                        <input type="text" class="form-control" id="department" name="department" placeholder="Departamento *" required>
                    </div>
                    <div class="col-sm-4">
                        <label for="province" class="sr-only">Provincia</label>
                        <input type="text" class="form-control" id="province" name="province" placeholder="Provincia *" required>
                    </div>
                    <div class="col-sm-4">
                        <label for="district" class="sr-only">Distrito</label>
                        <input type="text" class="form-control" id="district" name="district" placeholder="Distrito *" required>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-sm-12">
                        <label for="address" class="sr-only">Dirección</label>
                        <input type="text" class="form-control" id="address" name="address" placeholder="Dirección *" required>
                    </div>
                </div>

                <h3 class="mt-3">3. Detalles de tu solicitud</h3>
                <div class="form-group">
                    <p>¿Qué tipo de solicitud quieres ingresar?</p>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" style="margin-top: 7px;" name="request_type" id="complaint" value="complaint" required>
                        <label class="form-check-label" for="complaint" style="margin-left: 1rem;">
                            Queja: Malestar o descontento respecto a la atención recibida
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" style="margin-top: 7px;" name="request_type" id="claim" value="claim">
                        <label class="form-check-label" for="claim" style="margin-left: 1rem;">
                            Reclamo: Disconformidad relacionada a productos y/o servicios
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="request_details">¿Cómo podemos ayudarte?</label>
                    <textarea class="form-control" id="request_details" name="request_details" rows="5" placeholder="Escribe aquí tu solicitud *" required></textarea>
                </div>

                <div class="form-group mt-3 text-center">
                    <p>Puedes adjuntar vouchers, estados de cuenta, imágenes u otros documentos para sustentar tu solicitud (opcional).</p>
                    <p>Archivos permitidos: .png / .jpeg / .docx / .doc / .pdf (máximo 2 archivos de 5MB cada uno)</p>






                    <!-- partial:index.partial.html -->

                    <p>Adjuntar archivo</p>
                    <div class="dropzone-box idRef6565 dropzone-area">
                        <div class="file-upload-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                            </svg>
                        </div>
                        <p>Haga clic para cargar o arrastre y suelte</p>

                        <input type="file" id="uploaded_file" name="uploaded_file[]" multiple>
                        <p class="message">No hay archivos seleccionados</p>
                    </div>
                    <div class="dropzone-actions">
                        <button type="reset">
                            Cancel
                        </button>

                    </div>


                    <div class="file-input-container text-center">
                        <button type="submit" class="btn btn-outline-primary-2 btn-minwidth-sm mt-3">
                            <span>Enviar</span>
                            <i class="icon-long-arrow-right"></i>
                        </button>
                    </div>

                </div>

            </form>
        </div>
    </div>
</div>

@endsection
<!-- COOKIES AND POLICE: FOOTER -->
@cookieconsentview
@section('footer_page')


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropzoneBox = document.querySelector(".dropzone-box");
        const dropZoneElement = document.querySelector(".dropzone-area");
        const inputElement = document.getElementById("uploaded_file");
        const messageElement = dropZoneElement.querySelector(".message");

        // Mostrar nombre y tamaño de múltiples archivos
        const updateDropzoneFileList = (files) => {
            if (files.length === 0) {
                messageElement.textContent = 'No hay archivos seleccionados';
                return;
            }

            let fileList = '';
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                fileList += `${file.name} (${(file.size / 1024).toFixed(2)} KB)`;
                if (i < files.length - 1) fileList += '\n';
            }
            messageElement.innerHTML = fileList.replace(/\n/g, '<br>');
        };

        // Eventos para el input de archivos
        inputElement.addEventListener("change", (e) => {
            updateDropzoneFileList(inputElement.files);
        });

        // Eventos de drag and drop
        dropZoneElement.addEventListener("dragover", (e) => {
            e.preventDefault();
            dropZoneElement.classList.add("dropzone--over");
        });

        ["dragleave", "dragend"].forEach((type) => {
            dropZoneElement.addEventListener(type, (e) => {
                e.preventDefault();
                dropZoneElement.classList.remove("dropzone--over");
            });
        });

        dropZoneElement.addEventListener("drop", (e) => {
            e.preventDefault();
            dropZoneElement.classList.remove("dropzone--over");

            if (e.dataTransfer.files.length) {
                inputElement.files = e.dataTransfer.files;
                updateDropzoneFileList(inputElement.files);
            }
        });

        // Reset del formulario
        dropzoneBox.addEventListener("reset", () => {
            messageElement.textContent = 'No hay archivos seleccionados';
        });
    });





    // Función para cerrar manualmente las alertas
    function closeAlert(id) {
        const alert = document.getElementById(id);
        if (alert) {
            alert.classList.add('hide');
            setTimeout(() => {
                alert.remove();
            }, 500); // Tiempo que coincide con la transición CSS
        }
    }
</script>

@endsection