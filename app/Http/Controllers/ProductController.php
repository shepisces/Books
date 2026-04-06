<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Product;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService
    ) {}

    public function index()
    {
        $products = $this->productService->getAll();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $products = $this->productService->getAll();
        return view('products.create', compact('products'));
    }

    public function store(StoreProductRequest $request)
    {
        $this->productService->create($request);
        return redirect()->route('products.index')->with('success', 'Book added successfully.');
    }

    public function show(Product $product)
    {
        $product = $this->productService->getById($product);
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product = $this->productService->getById($product);
        return view('products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->productService->update($request, $product);
        return redirect()->route('products.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->productService->delete($product);
        return redirect()->route('products.index')->with('success', 'Book deleted successfully.');
    }
}