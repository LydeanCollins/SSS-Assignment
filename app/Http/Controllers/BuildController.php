<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Component;
use App\Models\Build;
use App\Models\ComponentCategory;

class BuildController extends Controller
{
    //
    function ShowBuilds() {
        $builds = Build::all();
        return view('builds.index', compact('builds'));
    }

    function ShowBuildsById($id) {
        $builds = Build::find($id);
        return view('builds.find', compact('builds'));
    }

    function CreateBuild() {
        $build = new Build();
        return view('builds.create', compact('build'));
    }

    function EditBuild($id) {
        $build = Build::find($id);
        $componentCategories = ComponentCategory::all();
        return view('builds.edit', compact('build', 'componentCategories'));
    }

    function UpdateBuild(Request $request, $id) {
        $build = Build::find($id);
        $build->update($request->all());
        return redirect()->route('builds.show', $build->id);
    }

    function DeleteBuild($id) {
        $build = Build::find($id);
        $build->delete();
        return redirect()->route('builds.show');
    }

    function StoreBuild(Request $request) {
        $build = Build::create($request->all());
        return redirect()->route('builds.index', $build->id);
    }
}
