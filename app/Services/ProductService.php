<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductService
{
    public function getList(Request $request)
    {
        $query = Product::query();

        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $query->orderBy($sortColumn, $sortOrder);

        return $query->paginate($request->get('per_page', 10));
    }

    public function create(array $data)
    {
        return Product::create($data);
    }
}