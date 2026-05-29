<?php

namespace App\Http\Controllers\blog;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicMethods;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
	public function BlogAll()
	{
		$blogs = Blog::latest()->get();
		return view('admin.backend.blog.all_blogs', compact('blogs'));
	}

	public function BlogAdd()
	{
		$categories = BlogCategory::latest()->get();
		return view('admin.backend.blog.add_blog', compact('categories'));
	}

	public function InsertBlog(Request $request)
	{
		$request->validate([
			'title' => 'required',
			'category_id' => 'required|integer|exists:blog_categories,id',
			'short_text' => 'required',
			'text' => 'required',
			'image' => 'required|mimes:jpg,jpeg,png',
		]);


        Blog::create($request->only('title', 'category_id', 'short_text', 'text') +
            ['image' => PublicMethods::saveImage($request->file('image'), destPath: 'upload/blogs/'),
            'slug' => strtolower(str_replace(' ', '-', $request->title))
        ]);

        $notification = array(
            'message' => 'new blog created successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('blog.all')->with($notification);
	}

    public function EditBlog($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = BlogCategory::latest()->get();

        return view('admin.backend.blog.edit_blog', compact('blog', 'categories'));
    }

    public function UpdateBlog(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:blogs,id',
            'title' => 'required',
            'category_id' => 'required|integer|exists:blog_categories,id',
            'short_text' => 'required',
            'text' => 'required',
            'image' => 'mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('image')) {
            $blog = Blog::find($request->id);
            PublicMethods::deleteOldImage($blog->image);
            $blog->update($request->only('title', 'category_id', 'short_text', 'text') +
                ['image' => PublicMethods::saveImage($request->file('image'), destPath: 'upload/blogs/'),
                    'slug' => strtolower(str_replace(' ', '-', $request->title))
                ]);
        } else {
            Blog::find($request->id)->update(
                $request->only('title', 'category_id', 'short_text', 'text') + [
                    'slug' => strtolower(str_replace(' ', '-', $request->title))
                ]);
        }

        $notification = array(
            'message' => 'blog updated successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('blog.all')->with($notification);
    }

    public function DeleteBlog(Request $request) {
        $request->validate(['id' => 'required|integer|exists:blogs,id']);
        $blog = Blog::find($request->id);
        PublicMethods::deleteOldImage($blog->image);
        $blog->delete();
        $notification = array(
            'message' => 'blog deleted successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('blog.all')->with($notification);
    }

    public function BlogsPage() {
        $blogCategories = BlogCategory::withCount('blogs')->get();
        $blogs = Blog::latest()->paginate(5);
        $recentBlogs = Blog::latest()->limit(3)->get();
        return view('home.blog.blogs_page', compact('blogCategories', 'blogs', 'recentBlogs'));
    }

    public function BlogDetail($slug) {
        $blogCategories = BlogCategory::withCount('blogs')->get();
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $recentBlogs = Blog::latest()->limit(3)->get();
        return view('home.blog.blog_detail', compact('blog', 'blogCategories', 'recentBlogs'));
    }

    public function CategoryBlogs($slug) {
        $category = BlogCategory::where('slug', $slug)->firstOrFail();
        $blogCategories = BlogCategory::withCount('blogs')->get();
        $blogs = Blog::where('category_id', $category->id)->paginate(5);
        $recentBlogs = Blog::latest()->limit(3)->get();

        return view('home.blog.category_blog', compact('category', 'blogs', 'blogCategories', 'recentBlogs'));
    }
}
