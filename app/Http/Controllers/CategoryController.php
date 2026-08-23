<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PHPUnit\Event\TestSuite\Loaded;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::with('products')->paginate(5);
        return view('admin.categories.index', compact('categories'));
    }

    public function create(){
        return view('admin.categories.create');
    }

    public function store(Request $request, Category $category){
    
    
        $validate = $request->validate(
            [
                 'name' => [
                    'required', 'string', 'max:255',
                    Rule::unique('categories', 'name')->ignore($category->id),
                 ],
                'description'=>'required|string|max:500',
                'status'=>'required|in:active,inactive',
            ]
        );
    
            Category::create($validate);
            return redirect()
            ->route('admin.categories.index')
            ->with('success','Category created successfully');

    }
    public function show(Category $category){
        $category->load('products');
        return view('admin.categories.show', compact('category'));
    }
}
