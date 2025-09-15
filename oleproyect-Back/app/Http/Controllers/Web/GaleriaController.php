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

class GaleriaController extends Controller
{
    public function web_galeria_listar(Request $request, $category = null, $subcategory = null)
    {
        $filtros = $request->input('filtros', []);
        $filtros = is_array($filtros) ? $filtros : explode(',', $filtros);
        $page = $request->input('page', 1);
        $view = $request->input('view', 'grid3');
        $orden = $request->input('orden', 'relevancia');
        $busqueda = $request->input('busqueda', '');

        // Procesar filtros de categoría/subcategoría de la URL
        if ($category) {
            $this->procesarFiltrosURL($category, $subcategory, $filtros);
        }

        // Obtener estructura de filtros con conteo de productos
        $estructura = $this->generarEstructuraFiltros($filtros,$busqueda);
        //   dd($estructura);exit;
        // Obtener productos filtrados
        $productos = $this->obtenerProductosFiltrados($filtros, $page, $orden, $busqueda);
        
        $productosView = 'web.pages.galeria.ajax.productos_' . $view;
        
        if ($request->ajax()) {
            return response()->json([
                'productos' => view($productosView, ['productos' => $productos])->render(),
                'pagination' => $productos->appends([
                    'filtros' => $filtros,
                    'view' => $view,
                    'orden' => $orden,
                    'busqueda' => $busqueda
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
            'ordenSeleccionado' => $orden,
            'busqueda' => $busqueda
        ]);
    }

    /**
     * Procesa los filtros que vienen por URL
     */
    private function procesarFiltrosURL($category, $subcategory, &$filtros)
    {
        if ($category) {
            if ($subcategory) {
                $filtros[] = "{$category}-{$subcategory}";
            } else {
                $filtros[] = "{$category}-null";
            }
        }
        
        $filtros = array_unique($filtros);
    }

    private function generarEstructuraFiltros(array $filtrosActivos = [],string $busqueda = '')
    {
        //Se suspende temporariamente el filtro de búsqueda - Esto es para columnas de filtros
        $categorias = DB::select('CALL USP_WEB_PRODUCTO_LISTAR_GALERIA_CATEGORIA(?)', [null]);
        
        
        // Procesar filtros activos
        $filtrosActivosMap = [];
        foreach ($filtrosActivos as $filtro) {
            list($categoriaId, $subcategoriaId) = explode('-', $filtro);
            $filtrosActivosMap[$categoriaId][$subcategoriaId] = true;
        }
        
        return collect($categorias)
            ->groupBy('id_producto_categoria')
            ->map(function ($itemsCategoria, $categoriaId) use ($filtrosActivosMap) {
                $categoria = $itemsCategoria->first();
                
                $subcategorias = $itemsCategoria
                    ->filter(function ($item) {
                        return $item->id_producto_categoria_sub !== null;
                    })
                    ->map(function ($item) use ($categoriaId, $filtrosActivosMap) {
                        return [
                            'id' => $item->id_producto_categoria_sub,
                            'nombre' => $item->nombre_categoria_sub,
                            'total_productos' => $item->total_productos,
                            'activo' => isset($filtrosActivosMap[$categoriaId][$item->id_producto_categoria_sub])
                        ];
                    })
                    ->values();
                
                $totalCategoria = $itemsCategoria->sum('total_productos');
              
                return [
                    'categoria' => [
                        'id' => $categoriaId,
                        'nombre' => $categoria->nombre_categoria,
                        'total_productos' => $totalCategoria,
                        'activo' => isset($filtrosActivosMap[$categoriaId])
                    ],
                    'subcategorias' => $subcategorias
                ];
            })
            ->values();
    }

    private function obtenerProductosFiltrados($filtros, $page, $orden = 'relevancia', string $busqueda = '')
    {

       
        $idUsuario = Auth::id() ?? 0;
        $pageSize = 12;
        
        // Procesar los filtros
        $categoriasIds = [];
        $subcategoriasIds = [];
        $soloCategorias = [];
        
        foreach ($filtros as $filtro) {
            list($categoriaId, $subcategoriaId) = explode('-', $filtro);
            
            if ($subcategoriaId === 'null') {
                $soloCategorias[] = $categoriaId;
            } else {
                $categoriasIds[] = $categoriaId;
                $subcategoriasIds[] = $subcategoriaId;
            }
        }
        
        // Convertir a cadenas para el procedimiento almacenado
        $categoriasStr = implode(',', array_unique($categoriasIds));
        $subcategoriasStr = implode(',', array_unique($subcategoriasIds));
        $soloCategoriasStr = implode(',', array_unique($soloCategorias));
        
        // Llamar al procedimiento almacenado con todos los parámetros
        $productos = DB::select('CALL USP_WEB_PRODUCTO_LISTAR_GALERIA(?,?,?,?,?,?,?,?)', [
            $page, 
            $pageSize, 
            $idUsuario,
            $categoriasStr,
            $subcategoriasStr,
            $soloCategoriasStr,
            $orden,
            $busqueda
        ]);
// dd($productos);;exit;
      
        // Contar el total de productos para la paginación
        $total = $this->contarProductosFiltrados($categoriasIds, $subcategoriasIds, $soloCategorias, $busqueda);
        
        return new \Illuminate\Pagination\LengthAwarePaginator(
            collect($productos),
            $total,
            $pageSize,
            $page,
            [
                'path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
                'query' => [
                    'filtros' => $filtros,
                    'orden' => $orden,
                    'busqueda' => $busqueda
                ]
            ]
        );
    }

    /**
     * Cuenta los productos filtrados (para paginación)
     */
    private function contarProductosFiltrados($categoriasIds, $subcategoriasIds, $soloCategorias, $busqueda)
    {
        return DB::table('administracion_producto')
            ->where(function($query) use ($categoriasIds, $subcategoriasIds, $soloCategorias) {
                // Productos con categoría y subcategoría
                if (!empty($categoriasIds)) {
                    $query->whereIn('id_producto_categoria', $categoriasIds)
                          ->whereIn('id_producto_categoria_sub', $subcategoriasIds);
                }
                
                // Productos solo con categoría (subcategoría null)
                if (!empty($soloCategorias)) {
                    $query->orWhere(function($q) use ($soloCategorias) {
                        $q->whereIn('id_producto_categoria', $soloCategorias)
                          ->whereNull('id_producto_categoria_sub');
                    });
                }
            })
            ->when(!empty($busqueda), function($query) use ($busqueda) {
                $query->where(function($q) use ($busqueda) {
                    $q->where('nombre', 'LIKE', "%{$busqueda}%")
                      ->orWhere('descripcion', 'LIKE', "%{$busqueda}%")
                      ->orWhere('codigo_producto', 'LIKE', "%{$busqueda}%");
                });
            })
            ->count();
    }
}