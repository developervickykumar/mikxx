<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class PostController extends Controller
{
    public function index()
{

  
    // Load primary tabs with children and their descendants in advance
    $primaryTabs = Category::select('id', 'name', 'parent_id', 'position')
        ->where('parent_id', 116468)
        ->with(['childrenRecursive:id,name,parent_id,icon']) // Load all children with minimal fields
        ->orderBy('position')
        ->get();

    // Collect all child IDs to batch load descendants
    $childIds = $primaryTabs->flatMap(function ($tab) {
        return $tab->childrenRecursive->pluck('id');
    })->unique();

    // Load all descendants in a single query and group by parent_id
    $descendants = Category::select('id', 'name', 'parent_id')
        ->whereIn('parent_id', $childIds)
        ->get()
        ->groupBy('parent_id');

    // Post types loading
    $postParent = Category::select('id')->where('name', 'post')->firstOrFail();  

    $postTypes = Category::select('id', 'name', 'icon')
        ->where('parent_id', $postParent->id)
        ->get();

    // Right sidebar categories (level 1 and level 2)
    $rightSidebarMain = Category::select('id', 'name')
        ->where('parent_id', 111735)
        ->get();

    $rightSidebarChildren = Category::select('id', 'name', 'parent_id')
        ->whereIn('parent_id', $rightSidebarMain->pluck('id'))
        ->get()
        ->groupBy('parent_id');

    return view('backend.post.index', compact(
        'postTypes',
        'primaryTabs',
        'descendants',
        'rightSidebarMain',
        'rightSidebarChildren'
    ));
}

    

    
    public function getChildren($id)
    {

        $children = Category::where('parent_id', $id)
            ->select('id', 'name', 'icon')
            ->get();

        return response()->json($children);
    }
    
 }