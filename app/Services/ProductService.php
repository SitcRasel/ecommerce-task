<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Interfaces\ProductRepositoryInterface;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface $repo
    ) {}

    public function store(array $data)
    {
        if (isset($data['image'])) {

            $data['image'] = $data['image']
                ->store('products', 'public');
        }

        $data['slug'] = Str::slug($data['name']) . '-' . time();

        return $this->repo->create($data);
    }

    public function update(Product $product, array $data)
{
    if (isset($data['image'])) {

        if ($product->image) {

            Storage::disk('public')
                ->delete($product->image);
        }

        $data['image'] = $data['image']
            ->store('products', 'public');
    }

    $data['slug'] = Str::slug($data['name']) . '-' . time();

    return $this->repo
        ->update($product, $data);
}

public function delete(Product $product)
{
    if ($product->image) {

        Storage::disk('public')
            ->delete($product->image);
    }

    return $this->repo->delete($product);
}

}