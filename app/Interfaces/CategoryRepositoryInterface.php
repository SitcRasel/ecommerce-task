<?php

namespace App\Interfaces;

interface CategoryRepositoryInterface
{
    public function all();
    public function parents();
    public function find($id);
    public function create(array $data);
    public function update($category, array $data);
    public function delete($category);
    public function getSubcategories($parentId);
    public function canDelete($category);
}