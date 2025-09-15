@extends('web.base')

@section('head_page')
@vite(['resources/sass/web_gallery.scss'])
@endsection

@section('content')
<!-- Start All Title Box -->
@include('web.partials.breadcrumb')
<!-- End All Title Box -->

<div class="container">
    <div class="row mb-2">
        <div class="col-lg-9">
            <!-- Toolbar -->
            <div class="toolbar mb-4">
                <div class="filters-toolbar-wrapper">
                    <div class="row align-items-center">
                        <!-- Vista options -->
                        <div class="col-md-4">
                            <div class="view-options">
                                <button type="button" class="view-btn" data-view="grid1" title="Vista de lista">
                                    <i class="fas fa-list"></i>
                                </button>
                                <button type="button" class="view-btn" data-view="grid2" title="2 Columnas">
                                    <i class="fas fa-th-large"></i>
                                </button>
                                <button type="button" class="view-btn active" data-view="grid3" title="3 Columnas">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button type="button" class="view-btn" data-view="grid4" title="4 Columnas">
                                    <i class="fas fa-th-list"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Contador -->
                        <div class="col-md-4 text-center">
                            <span class="filters-toolbar__product-count ">Total: <span class="cantidadTxt">{{ $productos->total() }}</span></span>
                        </div>

                        <!-- Ordenamiento -->
                        <div class="col-md-4 text-right">
                            <select name="sortby" id="orden" class="form-control">
                                <option value="relevancia" {{ request('orden') == 'relevancia' ? 'selected' : '' }}>Relevancia</option>
                                <option value="precio_asc" {{ request('orden') == 'precio_asc' ? 'selected' : '' }}>Precio: Menor a mayor</option>
                                <option value="precio_desc" {{ request('orden') == 'precio_desc' ? 'selected' : '' }}>Precio: Mayor a menor</option>
                                <!-- <option value="mas_vendidos" {{ request('orden') == 'mas_vendidos' ? 'selected' : '' }}>Más vendidos</option>
                                <option value="mas_favoritos" {{ request('orden') == 'mas_favoritos' ? 'selected' : '' }}>Más favoritos</option> -->
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenedor de Productos -->
            <!-- En tu sección principal -->
            <div id="loading" class="text-center py-4" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Cargando...</span>
                </div>
                <p>Cargando productos...</p>
            </div>

            <div id="productos-container" class="view-{{ request('view', 'grid3') }}">
                @include('web.pages.galeria.ajax.productos_grid3', ['productos' => $productos])
            </div>

            <div id="pagination-container" class="d-flex justify-content-center mt-4">
                {{ $productos->appends(request()->query())->links() }}
            </div>
        </div>

        <!-- Sidebar de Filtros -->
        <aside class="col-lg-3 order-lg-first">
            <div class="sidebar sidebar-shop">
                <div class="widget widget-clean">
                    <label>Filtros:</label>
                    <a href="#" id="limpiar-filtros" class="btn clsBotonLimpiarTodo">Limpiar todo</a>
                </div>
                @include('web.pages.galeria.ajax.filtro_categoria')
            </div>
        </aside>

    </div>
</div>
@endsection

@section('footer_page')

<script>
    $(document).ready(function() {
        // Variables de estado
        let currentView = '{{ request("view", "grid3") }}';
        let currentOrder = '{{ request("orden", "relevancia") }}';
        let currentPage = '{{ request("page", 1) }}';
        let isLoading = false;
        let currentFilters = [];

        // Inicializar vista activa
        function initializeView() {
            $('.view-btn').removeClass('active');
            $(`.view-btn[data-view="${currentView}"]`).addClass('active');
            $('#productos-container').removeClass('view-grid1 view-grid2 view-grid3 view-grid4')
                .addClass(`view-${currentView}`);
        }

        // Inicializar desde URL
        function initializeFromURL() {
            const urlParams = new URLSearchParams(window.location.search);
            // Aplicar filtros desde URL
            const urlFilters = urlParams.get('filtros') || urlParams.get('busqueda') ? urlParams.get('filtros').split(',') : [];
            applyFiltersFromURL(urlFilters);

            // Actualizar parámetros
            currentView = urlParams.get('view') || currentView;
            currentOrder = urlParams.get('orden') || currentOrder;
            currentPage = urlParams.get('page') || currentPage;

            // Inicializar vista
            initializeView();
            $('#orden').val(currentOrder);
        }

        // Aplicar filtros desde URL
        function applyFiltersFromURL(filters) {
            // Resetear todos los filtros
            $('.filtro-subcategoria').prop('checked', false);
            $('.filtro-titulo').removeClass('active').find('i.fa-check-circle').remove();

            // Aplicar nuevos filtros
            filters.forEach(filtro => {
                if (filtro.includes('-null')) {
                    // Categoría principal
                    $(`.filtro-titulo[data-value="${filtro}"]`).addClass('active')
                        .append('<i class="fas fa-check-circle text-success ml-2"></i>');
                } else {
                    // Subcategoría
                    $(`.filtro-subcategoria[value="${filtro}"]`).prop('checked', true);
                }
            });

            currentFilters = filters;
        }

        // Función para cargar productos con AJAX
        function loadProducts(page = 1, resetPagination = false) {
            if (isLoading) return;

            isLoading = true;
            currentPage = resetPagination ? 1 : page;

            // Obtener filtros seleccionados
            currentFilters = [
                ...$('.filtro-subcategoria:checked').map(function() {
                    return $(this).val();
                }).get(),
                ...$('.filtro-titulo.active').map(function() {
                    return $(this).data('value');
                }).get()
            ];

            // Mostrar loading
            $('#loading').show();
            $('#productos-container').css('opacity', '0.5');
            $('#pagination-container').hide();

            // Llamada AJAX
            $.ajax({
                url: '{{ route("web_gallery") }}',
                type: 'GET',
                data: {
                    filtros: currentFilters,
                    page: currentPage,
                    view: currentView,
                    orden: currentOrder,
                    ajax: 1
                },
                success: function(response) {
                    let result = JSON.parse(response);
                    if (result && result.productos) {
                        // Actualizar el contenido de los productos y la paginación
                        $('#productos-container').html(result.productos).css('opacity', '1');
                        $('#pagination-container').html(result.pagination).show();

                        // Actualizar contador
                        $('.cantidadTxt').text(response.total);
                    } else {
                        console.error('La respuesta AJAX no tiene el formato esperado.');
                    }
                },
                error: function(xhr) {
                    console.error('Error en la solicitud AJAX:', xhr.responseText);
                    alert('Error al cargar los productos. Por favor intenta nuevamente.');
                },
                complete: function() {
                    isLoading = false;
                    $('#loading').hide();
                }
            });
        }

        // Actualizar contador de productos
        function updateProductCounter(total, from, to) {
            $('.cantidadTxt').text(total);
        }

        // Actualizar URL sin recargar
        function updateURL() {
            const params = new URLSearchParams();

            if (currentFilters.length) params.append('filtros', currentFilters.join(','));
            if (currentPage > 1) params.append('page', currentPage);
            params.append('view', currentView);
            params.append('orden', currentOrder);

            const newUrl = `${window.location.pathname}?${params.toString()}`;
            history.pushState({
                path: newUrl
            }, '', newUrl);
        }

        // Evento para títulos de categoría
        $(document).on('click', '.filtro-titulo', function(e) {
            if ($(this).attr('data-toggle') === 'collapse') {
                // Solo manejar el colapso, no la selección
                return;
            }

            e.preventDefault();

            // Toggle clase active
            $(this).toggleClass('active');

            // Si es una categoría con subcategorías, deseleccionar todas sus subcategorías
            const widget = $(this).closest('.widget-collapsible');
            if (widget.length) {
                widget.find('.filtro-subcategoria').prop('checked', false);
            }

            // Actualizar icono de selección
            if ($(this).hasClass('active')) {
                $(this).append('<i class="fas fa-check-circle text-success ml-2"></i>');
            } else {
                $(this).find('i.fa-check-circle').remove();
            }

            loadProducts(1, true);
        });

        // Evento para subcategorías (checkboxes)
        $(document).on('change', '.filtro-subcategoria', function() {
            // Si se selecciona una subcategoría, deseleccionar el título de categoría
            const widget = $(this).closest('.widget-collapsible');
            widget.find('.filtro-titulo').removeClass('active').find('i.fa-check-circle').remove();

            loadProducts(1, true);
        });

        // Eventos para cambiar vista
        $('.view-btn').click(function() {
            currentView = $(this).data('view');
            initializeView();
            loadProducts(1, true);
        });

        // Evento para cambiar orden
        $('#orden').change(function() {
            currentOrder = $(this).val();
            loadProducts(1, true);
        });

        // Evento para limpiar filtros
        $('#limpiar-filtros').click(function(e) {
            e.preventDefault();
            $('.filtro-subcategoria').prop('checked', false);
            $('.filtro-titulo').removeClass('active').find('i.fa-check-circle').remove();
            currentFilters = [];
            loadProducts(1, true);
            //========= pendiente: Actualizar Div de filtros
            //  window.location.href = "/web_gallery";
        });

        // Paginación
        $(document).on('click', '#pagination-container a', function(e) {
            e.preventDefault();
            const page = $(this).attr('href').split('page=')[1];
            loadProducts(page);
        });

        // Manejar popstate (navegación adelante/atrás)
        window.addEventListener('popstate', function() {
            const urlParams = new URLSearchParams(window.location.search);

            // Obtener parámetros de la URL
            const urlFilters = urlParams.get('filtros') ? urlParams.get('filtros').split(',') : [];
            currentView = urlParams.get('view') || currentView;
            currentOrder = urlParams.get('orden') || currentOrder;
            currentPage = urlParams.get('page') || currentPage;

            // Aplicar filtros desde URL
            applyFiltersFromURL(urlFilters);

            // Actualizar UI
            initializeView();
            $('#orden').val(currentOrder);

            // Cargar productos
            loadProducts(currentPage);
        });

        // Inicializar
        initializeFromURL();
        loadProducts(currentPage);
    });
</script>
@endsection