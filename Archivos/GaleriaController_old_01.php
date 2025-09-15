<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;
use Session;
use Illuminate\Support\Collection;

class GaleriaController  extends Controller {

    public function web_galeria_listar(Request $request)
    {

    $filtros = $request->input('filtros', []);
    $filtros = is_array($filtros) ? $filtros : explode(',', $filtros);
    $page = $request->input('page', 1);
    $view = $request->input('view', 'grid3'); // Vista por defecto
    $orden = $request->input('orden', 'relevancia'); // Nuevo parámetro de ordenamiento
    
    // Obtener estructura de filtros
    $estructura = $this->generarEstructuraFiltros();
    
    // Obtener productos filtrados (pasamos el parámetro de orden)
    $productos = $this->obtenerProductosFiltrados($filtros, $page, $orden);
    
    // Determinar qué vista usar
    $productosView = 'web.pages.galeria.ajax.productos_' . $view;
    
    if ($request->ajax()) {
        return response()->json([
            'productos' => view($productosView, ['productos' => $productos])->render(),
            'pagination' => $productos->appends([
                'filtros' => $filtros,
                'view' => $view,
                'orden' => $orden // Agregamos el parámetro de orden a los links
            ])->links()->toHtml(),
            'from' => $productos->firstItem(),
            'to' => $productos->lastItem(),
            'total' => $productos->total()
        ]);
    }
    
    return view('web.pages.web_gallery', [
        'estructura' => $estructura,
        'productos' => $productos,
        'filtrosSeleccionados' => $filtros,
        'currentView' => $view,
        'ordenSeleccionado' => $orden // Pasamos el orden seleccionado a la vista
    ]);


    }

    private function generarEstructuraFiltros()
    {
        $categorias = DB::select('CALL USP_WEB_PRODUCTO_LISTAR_GALERIA_CATEGORIA()');
        return collect($categorias)
            ->groupBy('id_producto_categoria')
            ->map(function ($itemsCategoria, $categoriaId) {
                $categoria = $itemsCategoria->first();
                
                $subcategorias = $itemsCategoria
                    ->groupBy('id_producto_categoria_sub')
                    ->map(function ($itemsSubcategoria, $subcategoriaId) {
                        $subcategoria = $itemsSubcategoria->first();
                        return [
                            'id' => $subcategoriaId,
                            'nombre' => $subcategoria->nombre_categoria_sub,
                            'total_productos' => $itemsSubcategoria->count()
                        ];
                    })
                    ->values();
                
                return [
                    'categoria' => [
                        'id' => $categoriaId,
                        'nombre' => $categoria->nombre_categoria,
                        'total_productos' => $subcategorias->sum('total_productos')
                    ],
                    'subcategorias' => $subcategorias
                ];
            })
            ->values();
    }

    private function obtenerProductosFiltrados($filtros, $page, $orden = 'relevancia')
    {
    $idUsuario = Auth::id() ?? 0;
    $pageSize = 12;
    
    // Procesar los filtros
    $categoriasIds = [];
    $subcategoriasIds = [];
    
    foreach ($filtros as $filtro) {
        list($categoriaId, $subcategoriaId) = explode('-', $filtro);
        $categoriasIds[] = $categoriaId;
        $subcategoriasIds[] = $subcategoriaId;
    }
    
    // Eliminar duplicados y convertir a cadenas
    $categoriasStr = implode(',', array_unique($categoriasIds));
    $subcategoriasStr = implode(',', array_unique($subcategoriasIds));
    
    /*
    // Determinar el orden según el parámetro recibido
    $ordenQuery = '';
    switch ($orden) {
        case 'precio_asc':
            $ordenQuery = 'ORDER BY precio ASC';
            break;
        case 'precio_desc':
            $ordenQuery = 'ORDER BY precio DESC';
            break;
        case 'relevancia':
        default:
            $ordenQuery = 'ORDER BY relevancia DESC'; // Orden por defecto
            break;
    }
    */
    
    // Modificar el procedimiento almacenado para incluir el orden
    $productos = DB::select('CALL USP_WEB_PRODUCTO_LISTAR_GALERIA(?,?,?,?,?,?)', [
        $page, 
        $pageSize, 
        $idUsuario,
        $categoriasStr,
        $subcategoriasStr,
        // $ordenQuery
        $orden
    ]);

    // Convertir a colección paginada
    $total = DB::table('administracion_producto')
        ->when(!empty($filtros), function($query) use ($categoriasIds, $subcategoriasIds) {
            $query->whereIn('id_producto_categoria', $categoriasIds)
                ->whereIn('id_producto_categoria_sub', $subcategoriasIds);
        })
        ->count();
    
    return new \Illuminate\Pagination\LengthAwarePaginator(
        collect($productos),
        $total,
        $pageSize,
        $page,
        [
            'path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
            'query' => [
                'filtros' => $filtros,
                'orden' => $orden // Mantenemos el parámetro de orden en los links
            ]
        ]
    );
    }

}