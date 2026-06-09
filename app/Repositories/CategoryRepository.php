<?php

namespace App\Repositories;

use App\Models\Category;
use App\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function all()
    {
        return Category::with('parent')
            ->latest()
            ->paginate(10);
    }

    public function parents()
    {
        return Category::whereNull('parent_id')
            ->get();
    }

    public function find($id)
    {
        return Category::findOrFail($id);
    }

    public function create(array $data)
    {
        return Category::create($data);
    }

    public function update($category, array $data)
    {
        $category->update($data);

        return $category;
    }

    public function delete($category)
    {
        return $category->delete();
    }

    public function getSubcategories($parentId)
    {
        return Category::where('parent_id', $parentId)
            ->get();
    }

    public function canDelete($category)
    {
        // HAS SUBCATEGORIES
        if ($category->children()->exists()) {
            return false;
        }

        // HAS PRODUCTS
        if ($category->products()->exists()) {
            return false;
        }

        return true;
    }
}