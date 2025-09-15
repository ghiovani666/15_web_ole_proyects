@php
    // Conversión segura del rating a número
    $ratingValue = isset($rating) ? $rating : 0;
    
    // Limpieza y conversión numérica
    if (is_string($ratingValue)) {
        $ratingValue = str_replace(',', '.', $ratingValue); // Convertir comas a puntos
        $ratingValue = preg_replace('/[^0-9.]/', '', $ratingValue); // Eliminar caracteres no numéricos
    }
    
    $ratingNumber = (float)$ratingValue;
    $ratingNumber = max(0, min(5, $ratingNumber)); // Asegurar rango 0-5
    
    // Cálculo de estrellas
    $fullStars = floor($ratingNumber);
    $halfStar = ($ratingNumber - $fullStars) >= 0.5 ? 1 : 0;
    $emptyStars = 5 - $fullStars - $halfStar;
@endphp

<div class="product-rating">
    {{-- Estrellas llenas --}}
    @for($i = 0; $i < $fullStars; $i++)
        <i class="fas fa-star text-warning"></i>
    @endfor

    {{-- Media estrella --}}
    @if($halfStar)
        <i class="fas fa-star-half-alt text-warning"></i>
    @endif

    {{-- Estrellas vacías --}}
    @for($i = 0; $i < $emptyStars; $i++)
        <i class="far fa-star text-muted"></i>
    @endfor

    @if(isset($label) || isset($slot))
        <span class="ml-1">
            {{ $label ?? '' }}
            {{ $slot }}
        </span>
    @endif
</div>