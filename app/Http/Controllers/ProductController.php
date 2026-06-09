<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use App\Services\CategoryService;
use App\Http\Requests\ProductRequest;
use App\Interfaces\ProductRepositoryInterface;

class ProductController extends Controller
{
    public function __construct(
        protected ProductRepositoryInterface $repo,
        protected ProductService $service,
        protected CategoryService $CategoryService
    ) {}

    public function all(){

     $products = Product::with('category')
        ->get()
        ->groupBy(fn ($product) => $product->category->name);

    return view('dashboard', compact('products'));
    }
    
    public function index()
    {
        $products = $this->repo->all();

        return view('products.index', compact('products'));
    }

    public function create()
    {
         $categories = $this->CategoryService->getParentCategories();

        return view('products.create', compact('categories'));
    }

    public function store(ProductRequest $request)
    {
        $this->service->store($request->validated());

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully');
    }

   public function edit(Product $product)
{
    $categories = $this->CategoryService->getParentCategories();

    $subcategories = $this->CategoryService->getSubcategories($product->category->parent_id);

    return view('products.edit', compact( 'product','categories','subcategories'));
}

    public function update(ProductRequest $request, Product $product)
    {
        $this->service->update($product, $request->validated());

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        $this->service->delete($product);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}