<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function getAll()
    {
        return Product::all();
    }

    public function getById(Product $product)
    {
        return $product;
    }

    public function create(Request $request): Product
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->handleImageUpload($request->file('image'));
        }

        return Product::create($data);
    }

    public function update(Request $request, Product $product): Product
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteImage($product->image);
            $data['image'] = $this->handleImageUpload($request->file('image'));
        }

        $product->update($data);

        return $product;
    }

    public function delete(Product $product): void
    {
        $this->deleteImage($product->image);
        $product->delete();
    }

    private function handleImageUpload($image): string
    {
        $imageName = time() . '.' . $image->extension();
        $image->move(public_path('images'), $imageName);
        return 'images/' . $imageName;
    }

    private function deleteImage(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            unlink(public_path($imagePath));
        }
    }
}