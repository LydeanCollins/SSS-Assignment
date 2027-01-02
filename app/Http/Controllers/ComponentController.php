<?php

namespace App\Http\Controllers;

use App\Http\Controllers\BuildController;
use Illuminate\Http\Request;

use App\Models\Component;
use App\Models\Build;
use App\Models\ComponentCategory;

class ComponentController extends Controller
{
    function AddComponent(){
        $component = new Component();
        $componentCategories = ComponentCategory::all();
        return view('Build.edit', compact('component', 'componentCategories'));
    }
    function StoreComponent($id){
        $build = Build::find($id);

        $data = [
            'name' => request('name'),
            'price' => request('price'),
            'component_category_id' => request('component_category_id'),
        ];
        $build->components()->create($data);
        return redirect()->route('builds.edit', $build->id)->with('success','');
    }
    function DeleteComponent($id){
        $build = Build::find($id);

        $component = Component::find($id);
        $component->delete();
        return redirect()->route('builds.index', $build->id)->with('success','');    
    }
}
