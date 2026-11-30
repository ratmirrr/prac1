<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;

class CategoryController extends ApiController
{
    public function index()
    {
        $categories = Category::with('parent')->withCount('films')->orderBy('id')->get();

        return response()->json([
            'categories' => $categories->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'parentCategory' => $c->parent
                    ? ['id' => $c->parent->id, 'name' => $c->parent->name]
                    : null,
                'filmCount' => $c->films_count,
            ])->values(),
        ]);
    }
}