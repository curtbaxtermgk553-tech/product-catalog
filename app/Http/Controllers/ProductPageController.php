<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductPageController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = [
            'category_id' => $request->integer('category_id') ?: null,
            'search' => $request->string('search')->trim()->toString() ?: null,
        ];

        $products = Product::query()
            ->with('category')
            ->filter($filters)
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Products/Index', [
            'products' => ProductResource::collection($products),
            'categories' => CategoryResource::collection(
                Category::query()->orderBy('name')->get(),
            ),
            'filters' => $filters,
        ]);
    }

    public function show(Product $product): Response
    {
        return Inertia::render('Products/Show', [
            'product' => ProductResource::make($product->load('category')),
        ]);
    }
}
