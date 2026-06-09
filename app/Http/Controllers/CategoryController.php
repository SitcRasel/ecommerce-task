<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CategoryService;
use App\Interfaces\CategoryRepositoryInterface;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{

 public function __construct(
        protected CategoryRepositoryInterface $repo,
        protected CategoryService $service
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
     $categories = $this->repo->all();
    return view('categories.index', compact('categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    $parents = $this->repo->parents();
    return view('categories.create', compact('parents'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest  $request)
    {
        //
    $this->service->store($request->validated());

    return redirect()
        ->route('categories.index')
        ->with('success', 'Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
 public function edit(Category $category)
    {
        $parents = $this->repo->parents();

        return view('categories.edit', compact('category', 'parents'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(CategoryRequest $request, Category $category)
    {
        $this->service->update($category, $request->validated());

        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Category $category)
    {
        $result = $this->service->delete($category);

        return redirect()
            ->route('categories.index')
            ->with(
                $result['status'] ? 'success' : 'error',
                $result['message']
            );
    }

    public function subcategories($id)
    {
        return response()->json(
            $this->service->getSubcategories($id)
        );
    }
}
