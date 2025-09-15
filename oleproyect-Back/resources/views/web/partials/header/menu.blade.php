@php
$footerData = Helpers::footer_();
$headerData = Helpers::cart_heder();
@endphp
<header class="header header-2 header-intro-clearance">
    <div class="header-top">
        <div class="container clsMovilContainer">


            <div class="header-left">
                <p class="text-white p_fsize_12"><i class="fa-solid fa-phone mr-2"></i> Cell: <a href="#"> {{ $footerData[0]->contacto_telefono }} </a></p>
                @isset($footerData[0]->url_mapa)
                <a href="/web_ubicacion" class="ml-1"> / <i class="fa-solid fa-location-dot mr-2"></i> Ubicación</a>
                @endisset
               
                <ul class="social-links clsRedesSocialesAlign" style="margin-left: 1rem;">
                    @isset($footerData[0]->red_social_facebook)
                    <li><a href="{{ $footerData[0]->red_social_facebook }}" title="Facebook" target="_blank" class="clsMovilRedesColor"><i class="fab fa-facebook-f"></i></a></li>
                    @endisset

                    @isset($footerData[0]->red_social_twitter)
                    <li><a href="{{ $footerData[0]->red_social_twitter }}" title="Twitter" target="_blank"  class="clsMovilRedesColor"><i class="fab fa-twitter"></i></a></li>
                    @endisset

                    @isset($footerData[0]->red_social_instagram)
                    <li><a href="{{ $footerData[0]->red_social_instagram }}" title="Instagram" target="_blank"  class="clsMovilRedesColor"><i class="fab fa-instagram"></i></a></li>
                    @endisset

                    @isset($footerData[0]->red_social_linkedin)
                    <li><a href="{{ $footerData[0]->red_social_linkedin }}" title="Linkedin" target="_blank"  class="clsMovilRedesColor"><i class="fab fa-linkedin-in"></i></a></li>
                    @endisset

                    @isset($footerData[0]->red_social_youtobe)
                    <li><a href="{{ $footerData[0]->red_social_youtobe }}" title="Youtube" target="_blank"  class="clsMovilRedesColor"><i class="fab fa-youtube"></i></a></li>
                    @endisset
                </ul>
            </div>

            <div class="header-right" style="padding-bottom: 4px;padding-top: 3px;">
                <ul class="top-menu" style="gap: unset;">


                    <div class="clsListImagenesHeaderMovil" style="display: none;">
                        <a id="testId-store-links-0" href="https://www.falabella.com.pe/falabella-pe/seller/CAPRE%20IMPORT" target="_blank" rel="noreferrer">
                            <img src="../imagenes/logos_movil/logo_farabella.png" alt="Falabella">
                        </a>
                        <a id="testId-store-links-0" href="https://simple.ripley.com.pe/tienda/capre-peru-6048571?srsltid=AfmBOoqLDDe887_5ecM3jNBDNCikB-U-mUQz5029c3ErgLr1JfJPV58y&type=catalog" target="_blank" rel="noreferrer">
                            <img src="../imagenes/logos_movil/logo_ripley.png" alt="Ripley" >
                        </a>
                        <a id="testId-store-links-0" href="https://www.plazavea.com.pe/capre?srsltid=AfmBOooMtPl82nxYafgnVH1ijACi_48OAXtZ6ghOkUC0T_YY6OboZs9K" target="_blank" rel="noreferrer">
                            <img src="../imagenes/logos_movil/logo_reatil.png" alt="Intercorp Retail" >
                        </a>
                        <a id="testId-store-links-3" href="https://www.falabella.com.pe/falabella-pe/product/122883512/Mesa-Plegable-Portatil-Escritorio-Table-Sala-Laptop-Ninos-Adultos/122883514?exp=linio&rid=Recs%21XLP%21PE_F.com%21Rec_1%21x%21Recently_products_XLP_linio%21home%21122883514%213%2118" target="_blank" rel="noreferrer">
                            <img src="../imagenes/logos_movil/logo_linio.png" alt="Linio">
                        </a>
                        <a id="testId-store-links-1" href="https://www.mercadolibre.com.pe/pagina/capre" target="_blank" rel="noreferrer">
                            <img src="../imagenes/logos_movil/logo_mercado_libre.png" alt="Mercado Libre" >
                        </a>
                    </div>

                    @guest
                    @if (Route::has('login'))
                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                    @endif
                    @if (Route::has('register'))
                    <a class="nav-link" href="{{ route('register') }}">{{ __('Registro') }}</a>
                    @endif
                    @else
                    <li class="nav-item">
                        <div class="header-dropdown">
                            <a href="#">Hola, {{ strtolower(Auth::user()->name) }}</a>
                            <div class="header-menu">
                                <ul>
                                    <li class="">
                                        <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="clsLogout">
                                            <i class="fa fa-power-off" style="margin-top: 7px;"></i> {{ __('Salir') }}
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>

                    @endguest
                </ul>
            </div><!-- End .header-right -->

        </div><!-- End .container -->
    </div><!-- End .header-top -->

    <div class="header-middle">
        <div class="container-fluid">
            <div class="header-left clsHeigtHeader">
                <button class="mobile-menu-toggler">
                    <span class="sr-only">Toggle mobile menu</span>
                    <i class="icon-bars"></i>
                </button>

                <a href="/" class="logo">
                    <img src="{{ URL::asset('imagenes/capre_login.svg') }}" alt="Capre Perú Logo" width="105" height="25">
                </a>
            </div><!-- End .header-left -->

            <div class="header-center clsHeigtHeader">
                <div class="header-search header-search-extended header-search-visible header-search-no-radius d-none d-lg-block">
                    <a href="#" class="search-toggle" role="button"><i class="icon-search"></i></a>
                    <form id="searchForm" action="{{ route('web_gallery') }}" method="GET" class="search-form searchForm">
                        <div class="header-search-wrapper header-search header-search-extended" style="margin-bottom: unset;">
                            <label for="q" class="sr-only">Search</label>
                            <input type="search"
                                class="form-control productSearch"
                                name="q"
                                id="productSearch"
                                placeholder="Buscar productos..."
                                required
                                value="{{ request('q') }}"
                                 autocomplete="off">
                            <button class="btn btn-primary search-btn searchButton" type="submit" id="searchButton">
                                <i class="icon-search"></i>
                            </button>
                            <div id="searchResults" class="search-results searchResults"></div>
                        </div>
                    </form>
                </div>
            </div>


            <div class="header-right clsHeigtHeader">

                <div class="account">
                    @guest
                    @if (Route::has('register'))
                    <a href="{{ route('login') }}" title="My account">
                        <div class="icon">
                            <i class="icon-user"></i>
                        </div>
                        <p>Mi cuenta</p>
                    </a>
                    @endif
                    @else
                    <a href="/ope_pedidos/listar_pedidos" title="My account">
                        <div class="icon">
                            <i class="icon-opencart"></i>
                        </div>
                        <p>Mis Compras</p>
                    </a>
                    @endguest

                </div>

                <div class="wishlist">
                    <a href="/web_wishlist" title="Wishlist">
                        <div class="icon">
                            <i class="icon-heart-o"></i>
                        </div>
                        <p>Favoritos</p>
                    </a>
                </div><!-- End .compare-dropdown -->

                <div class="dropdown cart-dropdown">
                    <a href="{{Cart::count()>0?'#':'/web_checkout/index'}}" class="dropdown-toggle" role="button" aria-haspopup="true" aria-expanded="false" data-display="static">
                        <div class="icon">
                            <i class="icon-shopping-cart"></i>
                            <span class="cart-count clsDetalle_CountCart">{{ Cart::count() }}</span>
                        </div>
                        <p>Cart</p>
                    </a>
                    @if (Cart::count() > 0)
                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="dropdown-cart-products">

                            @foreach($headerData as $cartItem)
                            <div class="product">
                                <div class="product-cart-details">
                                    <h4 class="product-title">
                                        <a href="/web_shopDetail">{{$cartItem->name}}</a>
                                    </h4>
                                    <span>
                                        <p>Precio: S/ {{$cartItem->price}}</p>
                                    </span>
                                    <span>
                                        <p>Cantidad: {{$cartItem->qty}}</p>
                                    </span>

                                </div>

                                <figure class="product-image-container">
                                    <a href="/web_shopDetail" class="product-image">
                                        <img src="../{{$cartItem->options->img}}" alt="product">
                                    </a>
                                </figure>
                                <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                            </div>
                            @endforeach

                        </div><!-- End .cart-product -->

                        <div class="dropdown-cart-total">
                            <span>Total</span>

                            <span class="cart-total-price">S/ {{Cart::total()}}</span>
                        </div><!-- End .dropdown-cart-total -->

                        <div class="dropdown-cart-action clsFontMenuAgregar">
                            <a href="/web_shopDetail_lista" class="btn btn-primary">Ver cesta</a>
                            <a href="/web_checkout/index" class="btn btn-primary">Comprar<i class="icon-long-arrow-right"></i></a>
                        </div><!-- End .dropdown-cart-total -->
                    </div>
                    @endif
                </div><!-- End .cart-dropdown -->
            </div><!-- End .header-right -->
        </div><!-- End .container -->
    </div><!-- End .header-middle -->

    <div class="header-bottom sticky-header">
        <div class="container-fluid">


            <div class="header-left">
                <div class="dropdown category-dropdown">
                    <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false" data-display="static"
                        title="Browse Categories">
                        Seleccionar Categoría
                    </a>

                    <div class="dropdown-menu">
                        <nav class="side-nav">
                            <ul class="menu-vertical sf-arrows">
                                @foreach(CategoryHelper::getFullMenu() as $category)
                                <li class="item-lead">
                                    <!-- Enlace para la categoría principal -->
                                    <a href="{{ route('web_gallery', ['category' => $category['id']]) }}">
                                        {{ $category['name'] }}
                                    </a>

                                    @if(count($category['subcategories']) > 0)
                                    <ul>
                                        @foreach($category['subcategories'] as $subcategory)
                                        <li>
                                            <!-- Enlace para subcategoría -->
                                            <a href="{{ route('web_gallery', [
                                                'category' => $category['id'],
                                                'subcategory' => $subcategory['id']
                                            ]) }}">
                                                {{ $subcategory['name'] }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                </li>
                                @endforeach
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>


            <div class="header-center clsRigthMenuHeader">
                <nav class="main-nav">
                    <ul class="menu sf-arrows">
                        <li class="{{ request()->is('/') ? 'active' : '' }} megamenu-container">
                            <a href="/" class="">Inicio</a>
                        </li>
                        <li class="{{ request()->is('web_about') ? 'active' : '' }}">
                            <a href="/web_about" class="">Nosotros</a>
                        </li>
                        <li class="{{ request()->is('web_gallery') ? 'active' : '' }}">
                            <a href="/web_gallery" class="">Galería</a>
                        </li>
                        <li class="{{ request()->is('web_contact') ? 'active' : '' }}">
                            <a href="/web_contact" class="">Contáctenos</a>
                        </li>
                    </ul><!-- End .menu -->
                </nav><!-- End .main-nav -->
            </div><!-- End .header-center -->
      

            <div>
                <ul class="clsListImagenesHeader">
                    <li>
                        <a id="testId-store-links-0" href="https://www.falabella.com.pe/falabella-pe/seller/CAPRE%20IMPORT" target="_blank" rel="noreferrer">
                            <img src="https://images.falabella.com/v3/assets/bltf4ed0b9a176c126e/blt1c66d999e64cc615/65e8d36201f38edd3412c2e0/falabella.com_green_store_tab.svg" alt="Falabella">
                        </a>
                    </li>
                    <li>
                        <a id="testId-store-links-0" href="https://simple.ripley.com.pe/tienda/capre-peru-6048571?srsltid=AfmBOoqLDDe887_5ecM3jNBDNCikB-U-mUQz5029c3ErgLr1JfJPV58y&type=catalog" target="_blank" rel="noreferrer">
                            <img src="https://camaraperuchile.org/wp-content/uploads/2022/04/ripley-1024x238.png" alt="Ripley" style="width: 15rem;padding: 0px 10px 0px 10px;">
                        </a>
                    </li>
                    <li>
                        <a id="testId-store-links-0" href="https://www.plazavea.com.pe/capre?srsltid=AfmBOooMtPl82nxYafgnVH1ijACi_48OAXtZ6ghOkUC0T_YY6OboZs9K" target="_blank" rel="noreferrer">
                            <img src="/imagenes/baner/Intercorp_Retail_capre.jpg" alt="Intercorp Retail" style="width: 15rem;padding: 0px 15px 0px 15px;">
                        </a>
                    </li>
                    <li>
                        <a id="testId-store-links-3" href="https://www.falabella.com.pe/falabella-pe/product/122883512/Mesa-Plegable-Portatil-Escritorio-Table-Sala-Laptop-Ninos-Adultos/122883514?exp=linio&rid=Recs%21XLP%21PE_F.com%21Rec_1%21x%21Recently_products_XLP_linio%21home%21122883514%213%2118" target="_blank" rel="noreferrer">
                            <img src="https://images.falabella.com/v3/assets/bltf4ed0b9a176c126e/blt718a39dfb15a80ed/63737dfecca9f010a904b2f6/logo-linio.svg" alt="Linio">
                        </a>
                    </li>
                    <li>
                        <a id="testId-store-links-1" href="https://www.mercadolibre.com.pe/pagina/capre" target="_blank" rel="noreferrer">
                            <img src="/imagenes/baner/mercado_libre_capre.jpg" alt="Mercado Libre" style="width: 12rem;padding: 0px 15px 0px 15px;">
                        </a>
                    </li>

                </ul>
            </div>
        </div><!-- End .container -->
    </div><!-- End .header-bottom -->
</header><!-- End .header -->
@include('web.pages.index.ajax.footermenulogin')
@push('scripts')
<script>
      //==================== BUSCADOR DEL MENU ====================
  document.addEventListener('DOMContentLoaded', function() {
        const searchInputx = document.querySelector('.productSearchx');
        const searchResultsx = document.querySelector('.searchResultsx');
        const searchFormx = document.querySelector('.searchFormx');
        const searchButtonx = document.querySelector('.searchButtonx');

        const searchInput = document.querySelector('.productSearch');
        const searchResults = document.querySelector('.searchResults');
        const searchForm = document.querySelector('.searchForm');
        const searchButton = document.querySelector('.searchButton');

        let timeoutId;

        // Función para realizar la búsqueda
        function performSearchx(query) {

            if (query.length < 2) {
                searchResultsx.style.display = 'none';
                return;
            }

            fetch(`{{ route('products.search') }}?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(products => {
                    console.log('%c [test]-470', 'font-size:13px; background:pink; color:#bf2c9f;', products)
                    if (products.length > 0) {
                        let html = '';
                        products.forEach(product => {
                            html += `
                            <div class="search-item" data-slug="${product.id_producto}">
                                <div class="d-flex align-items-center">
                                    <img src="{{ URL::asset('${product.url_imagen}') }}" 
                                        alt="${product.nombre}" 
                                        class="product-thumb me-3">
                                    <div>
                                        <div class="product-name">${product.nombre}</div>
                                        <div class="product-price">S/ ${parseFloat(product.precio).toFixed(2)}</div>
                                    </div>
                                </div>
                            </div>
                        `;
                        });
                        searchResultsx.innerHTML = html;
                        searchResultsx.style.display = 'block';
                    } else {
                        searchResultsx.innerHTML = '<div class="search-no-results">No se encontraron productos</div>';
                        searchResultsx.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error en la búsqueda:', error);
                    searchResultsx.innerHTML = '<div class="search-no-results">Error al buscar productos</div>';
                    searchResultsx.style.display = 'block';
                });
        }

        function performSearch(query) {

            if (query.length < 2) {
                searchResults.style.display = 'none';
                return;
            }

            fetch(`{{ route('products.search') }}?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(products => {
                    if (products.length > 0) {
                        let html = '';
                        products.forEach(product => {
                            html += `
                            <div class="search-item" data-slug="${product.id_producto}">
                                <div class="d-flex align-items-center">
                                    <img src="{{ URL::asset('${product.url_imagen}') }}" 
                                        alt="${product.nombre}" 
                                        class="product-thumb me-3">
                                    <div>
                                        <div class="product-name">${product.nombre}</div>
                                        <div class="product-price">S/ ${parseFloat(product.precio).toFixed(2)}</div>
                                    </div>
                                </div>
                            </div>
                        `;
                        });
                        searchResults.innerHTML = html;
                        searchResults.style.display = 'block';
                    } else {
                        searchResults.innerHTML = '<div class="search-no-results">No se encontraron productos</div>';
                        searchResults.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error en la búsqueda:', error);
                    searchResults.innerHTML = '<div class="search-no-results">Error al buscar productos</div>';
                    searchResults.style.display = 'block';
                });
        }


        // Eventos para enviar la búsqueda principal (AJAX)
        function handleMainSearch(query) {
            // Realizar búsqueda completa via AJAX
            fetch(`{{ route('web_gallery') }}?busqueda=${encodeURIComponent(query)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    window.location.href = `{{ route('web_gallery') }}?busqueda=${encodeURIComponent(query)}`;
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Fallback a redirección si falla AJAX
                });
        }

        //=========== EVENTOS DE BÚSQUEDA ===========
        // Evento input para búsqueda en tiempo real
        searchInputx.addEventListener('input', function() {
            clearTimeout(timeoutId);
            const query = this.value.trim();

            console.log('%c [test]-529', 'font-size:13px; background:pink; color:#bf2c9f;', )
            timeoutId = setTimeout(() => {
                performSearchx(query);
            }, 300);
        });
        searchInput.addEventListener('input', function() {
            clearTimeout(timeoutId);
            const query = this.value.trim();

            console.log('%c [test]-529', 'font-size:13px; background:pink; color:#bf2c9f;', )
            timeoutId = setTimeout(() => {
                performSearch(query);
            }, 300);
        });

        // Evento keydown para detectar Enter
        searchInputx.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const query = this.value.trim();
                if (query.length >= 2) {
                    handleMainSearch(query);
                }
            }
        });
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const query = this.value.trim();
                if (query.length >= 2) {
                    handleMainSearch(query);
                }
            }
        });

        // Evento click en el botón de búsqueda
        searchButtonx.addEventListener('click', function(e) {
            e.preventDefault();
            const query = searchInputx.value.trim();
            if (query.length >= 2) {
                handleMainSearch(query);
            }
        });
        searchButton.addEventListener('click', function(e) {
            e.preventDefault();
            const query = searchInput.value.trim();
            if (query.length >= 2) {
                handleMainSearch(query);
            }
        });

        // Evento submit del formulario
        searchFormx.addEventListener('submit', function(e) {
            e.preventDefault();
            const query = searchInputx.value.trim();
            if (query.length >= 2) {
                handleMainSearch(query);
            }
        });

        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const query = searchInputx.value.trim();
            if (query.length >= 2) {
                handleMainSearch(query);
            }
        });

        //===================================================================================
        // Delegación de eventos para los resultados
        searchResultsx.addEventListener('click', function(e) {
            const item = e.target.closest('.search-item');
            if (item) {
                const slug = item.getAttribute('data-slug');
                window.location.href = `/web_shopDetail/${slug}`;
            }
        });
        searchResults.addEventListener('click', function(e) {
            const item = e.target.closest('.search-item');
            if (item) {
                const slug = item.getAttribute('data-slug');
                window.location.href = `/web_shopDetail/${slug}`;
            }
        });


        // Ocultar resultados al hacer clic fuera
        document.addEventListener('click', function(e) {
            if (!searchInputx.contains(e.target) && !searchResultsx.contains(e.target) && !searchButtonx.contains(e.target)) {
                searchResultsx.style.display = 'none';
            }
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target) && !searchButton.contains(e.target)) {
                searchResultsx.style.display = 'none';
            }
        });

        // Mostrar resultados si hay texto en el input al enfocar
        searchInputx.addEventListener('focus', function() {
            if (this.value.trim().length >= 2) {
                performSearchx(this.value.trim());
            }
        });
        searchInput.addEventListener('focus', function() {
            if (this.value.trim().length >= 2) {
                performSearch(this.value.trim());
            }
        });


    });

    //==================== END BUSCADOR DEL MENU ====================
</script>
@endpush