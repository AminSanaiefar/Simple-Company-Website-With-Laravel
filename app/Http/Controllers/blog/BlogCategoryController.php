<?php

namespace App\Http\Controllers\blog;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    public function BlogCategoryAll()
    {
        $categories = BlogCategory::latest()->get();
        return view('admin.backend.blog.category.all_blog_categories', compact('categories'));
    }

    public function InsertCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:blog_categories,name|min:5|max:25',
        ]);

        BlogCategory::create(
            $request->only('name') +
            ['slug' => strtolower(str_replace(' ', '-', $request->name))]
        );

        $notification = array(
            'message' => 'Blog Category Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function DeleteBlogCategory(Request $request) {
        $request->validate(['id' => 'required|numeric|exists:blog_categories,id']);
        BlogCategory::findOrFail($request->id)->delete();
        return response()->json(['success' => true]);
    }

    public function EditBlogCategory($id) {
        $category = BlogCategory::findOrFail($id);
        return response()->json($category);
    }

    public function UpdateBlogCategory(Request $request) {
        $request->validate([
            'id' => 'required|numeric|exists:blog_categories,id',
            'name' => 'required|unique:blog_categories,name|min:5|max:25'
        ]);

        $category = BlogCategory::findOrFail($request->id);
        $category->update([
            'name'=>$request->name,
            'slug'=>strtolower(str_replace(' ', '-', $request->name))
        ]);

        $notification = array(
            'message' => 'Blog Category Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
