<?php

namespace App\Http\Controllers;

use App\Http\Controllers\BuildController;
use Illuminate\Http\Request;

use App\Models\Component;
use App\Models\Build;
use App\Models\ComponentCategory;

class ComponentController extends Controller
{
    function StoreComponent($id){
        $build = Build::find($id);

        $data = [
            'name' => request('name'),
            'price' => request('price'),
            'component_category_id' => request('component_category_id'),
        ];
        $build->components()->create($data);
        return redirect()->route('builds.edit', $build->id)->with('success','Component added successfully.');
    }
    function DeleteComponent($componentId){
        $component = Component::find($componentId);
        $build = $component->build;
        $component->delete();
        return redirect()->route('builds.edit', $build->id)->with('success','Component deleted successfully.');    
    }
}
