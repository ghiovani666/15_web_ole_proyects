<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;
use App\Models\Producto;

class GaleriaController extends Controller
{
    public function web_galeria_listar(Request $request, $category = null, $subcategory = null)
    {
        // Obtener parámetros de la solicitud
        $filtros = $request->input('filtros', []);
        $filtros = is_array($filtros) ? $filtros : explode(',', $filtros);
        $page = $request->input('page', 1);
        $view = $request->input('view', 'grid3');
        $orden = $request->input('orden', 'relevancia');
        
        // Procesar filtros de categoría/subcategoría de la URL
        if ($category) {
            $this->procesarFiltrosURL($category, $subcategory, $filtros);
        }

        // Obtener estructura de filtros con conteo de productos
        $estructura = $this->generarEstructuraFiltros($filtros);
        
        // Obtener productos filtrados
        $productos = $this->obtenerProductosFiltrados($filtros, $page, $orden);
    //    dd($productos);exit;
        $productosView = 'web.pages.galeria.ajax.productos_' . $view;
        
        if ($request->ajax()) {
            return response()->json([
                'productos' => view($productosView, ['productos' => $productos])->render(),
                'pagination' => $productos->appends([
                    'filtros' => $filtros,
                    'view' => $view,
                    'orden' => $orden
                ])->links()->toHtml(),
                'from' => $productos->firstItem(),
                'to' => $productos->lastItem(),
                'total' => $productos->total(),
                'estructura' => $estructura
            ]);
        }
        
        return view('web.pages.web_gallery', [
            'estructura' => $estructura,
            'productos' => $productos,
            'filtrosSeleccionados' => $filtros,
            'currentView' => $view,
            'ordenSeleccionado' => $orden
        ]);
    }

    /**
     * Procesa los filtros que vienen por URL y los combina con los filtros existentes
     */
    private function procesarFiltrosURL($category, $subcategory, &$filtros)
    {
        // Si tenemos categoría en la URL
        if ($category) {
            // Si también tenemos subcategoría
            if ($subcategory) {
                $filtros[] = "{$category}-{$subcategory}";
            } else {
                // Solo categoría (incluye productos sin subcategoría)
                $filtros[] = "{$category}-null";
            }
        }
        
        // Eliminar posibles duplicados
        $filtros = array_unique($filtros);
    }

    private function generarEstructuraFiltros(array $filtrosActivos = [])
    {
        $categorias = DB::select('CALL USP_WEB_PRODUCTO_LISTAR_GALERIA_CATEGORIA()');
        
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

    private function obtenerProductosFiltrados(array $filtros, $page, $orden)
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
                // Solo categoría (incluye productos sin subcategoría)
                $soloCategorias[] = $categoriaId;
            } else {
                // Combinación categoría-subcategoría
                $categoriasIds[] = $categoriaId;
                $subcategoriasIds[] = $subcategoriaId;
            }
        }
        
        // Eliminar duplicados
        $categoriasIds = array_unique($categoriasIds);
        $subcategoriasIds = array_unique($subcategoriasIds);
        $soloCategorias = array_unique($soloCategorias);
        
        // Construir la consulta base
        $query = DB::table('administracion_producto')
            ->where(function($query) use ($categoriasIds, $subcategoriasIds, $soloCategorias) {
                // Combinaciones categoría-subcategoría
                if (!empty($categoriasIds)) {
                    $query->whereIn('id_producto_categoria', $categoriasIds)
                          ->whereIn('id_producto_categoria_sub', $subcategoriasIds);
                }
                
                // Solo categorías (incluye NULL en subcategorías)
                if (!empty($soloCategorias)) {
                    $query->orWhere(function($q) use ($soloCategorias) {
                        $q->whereIn('id_producto_categoria', $soloCategorias)
                          ->whereNull('id_producto_categoria_sub');
                    });
                }
            });
        
        // Contar el total de productos para la paginación
        $total = $query->count();
        
        // Obtener los productos paginados
        $productos = $query->orderBy($this->getOrderColumn($orden), $this->getOrderDirection($orden))
            ->offset(($page - 1) * $pageSize)
            ->limit($pageSize)
            ->get();
        
        return new \Illuminate\Pagination\LengthAwarePaginator(
            $productos,
            $total,
            $pageSize,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => [
                    'filtros' => $filtros,
                    'orden' => $orden
                ]
            ]
        );
    }

    /**
     * Determina la columna de ordenamiento
     */
    private function getOrderColumn($orden)
    {
        switch ($orden) {
            case 'precio_asc':
            case 'precio_desc':
                return 'precio';
            case 'mas_vendidos':
                return 'ventas';
            case 'mas_favoritos':
                return 'favoritos_count';
            default: // relevancia
                return 'created_at';
        }
    }

    /**
     * Determina la dirección de ordenamiento
     */
    private function getOrderDirection($orden)
    {
        switch ($orden) {
            case 'precio_asc':
                return 'asc';
            case 'precio_desc':
            case 'mas_vendidos':
            case 'mas_favoritos':
                return 'desc';
            default: // relevancia
                return 'desc';
        }
    }
}