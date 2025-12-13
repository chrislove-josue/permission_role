<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(){ $categories = Category::all(); return view('categories.index', compact('categories')); }
    public function create(){ return view('categories.create'); }
    public function store(Request $r){ 
        $r->validate(['name'=>'required']);
        Category::create($r->only('name','description'));
        return redirect('/categories');
    }
    public function edit($id){ $cat = Category::findOrFail($id); return view('categories.edit', compact('cat')); }
    public function update(Request $r, $id){ 
        $cat = Category::findOrFail($id);
        $cat->update($r->only('name','description'));
        return redirect('/categories');
    }
    public function destroy($id){ 
        Category::findOrFail($id)->delete();
        return redirect('/categories');
    }
}
