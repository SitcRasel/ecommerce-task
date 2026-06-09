<?php
namespace App\Services;

use Illuminate\Support\Str;
use App\Interfaces\CategoryRepositoryInterface;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $repo
    ) {}

    public function store(array $data)
    {
        $data['slug'] = Str::slug($data['name']) . '-' . time();
        return $this->repo->create($data);
    }

    public function update($category, array $data)
    {
        $data['slug'] = Str::slug($data['name']) . '-' . time();
        return $this->repo->update($category, $data);
    }

    public function getSubcategories($parentId)
    {
        return $this->repo->getSubcategories($parentId);
    }

    public function getParentCategories()
    {
        return $this->repo->parents();
    }

    public function delete($category)
{
    if (! $this->repo->canDelete($category)) {

        return [
            'status' => false,
            'message' => 'Cannot delete category with products or subcategories.'
        ];
    }

    $this->repo->delete($category);

    return [
        'status' => true,
        'message' => 'Category deleted successfully.'
    ];
}
}