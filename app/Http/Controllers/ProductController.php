<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request, ProductService $service): AnonymousResourceCollection
    {
        $paginator = $service->list($request->filters());

        return ProductResource::collection($paginator);
    }
}
