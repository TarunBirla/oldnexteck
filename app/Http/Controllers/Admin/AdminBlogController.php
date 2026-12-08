<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AdminBlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('sort_order', 'asc')->latest()->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'              => 'required|string|max:255',
            'description'        => 'required|string',
            'image'              => 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096',
            'sort_order'         => 'nullable|integer',
            'is_active'          => 'nullable|boolean',
            'seo_title'          => 'nullable|string|max:255',
            'meta_description'   => 'nullable|string|max:500',
            'focus_keyword'      => 'nullable|string|max:255',
            'secondary_keywords' => 'nullable|string|max:1000',
            'featured_image_alt' => 'nullable|string|max:255',
            'author_name'        => 'nullable|string|max:150',
            'canonical_url'      => 'nullable|url|max:500',
        ]);

        $slug = Str::slug($request->title);
        $count = Blog::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug = "{$slug}-" . ($count + 1);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/blogs');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imagePath = 'uploads/blogs/' . $filename;
        }

        $payload = [
            'title'       => $request->title,
            'slug'        => $slug,
            'description' => $request->description,
            'image'       => $imagePath,
            'sort_order'  => $request->filled('sort_order') ? (int)$request->sort_order : 1,
            'is_active'   => $request->has('is_active') ? (bool)$request->is_active : true,
        ];

        foreach (['seo_title', 'meta_description', 'focus_keyword', 'secondary_keywords', 'featured_image_alt', 'author_name', 'canonical_url'] as $seoCol) {
            if (Schema::hasColumn('blogs', $seoCol)) {
                $payload[$seoCol] = $request->input($seoCol);
            }
        }

        Blog::create($payload);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post created successfully!');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title'              => 'required|string|max:255',
            'description'        => 'required|string',
            'image'              => 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096',
            'sort_order'         => 'nullable|integer',
            'is_active'          => 'nullable|boolean',
            'seo_title'          => 'nullable|string|max:255',
            'meta_description'   => 'nullable|string|max:500',
            'focus_keyword'      => 'nullable|string|max:255',
            'secondary_keywords' => 'nullable|string|max:1000',
            'featured_image_alt' => 'nullable|string|max:255',
            'author_name'        => 'nullable|string|max:150',
            'canonical_url'      => 'nullable|url|max:500',
        ]);

        if ($blog->title !== $request->title) {
            $slug = Str::slug($request->title);
            $count = Blog::where('slug', 'LIKE', "{$slug}%")->where('id', '!=', $blog->id)->count();
            if ($count > 0) {
                $slug = "{$slug}-" . ($count + 1);
            }
            $blog->slug = $slug;
        }

        if ($request->hasFile('image')) {
            if ($blog->image && File::exists(public_path($blog->image))) {
                File::delete(public_path($blog->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/blogs');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $blog->image = 'uploads/blogs/' . $filename;
        }

        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->sort_order = $request->filled('sort_order') ? (int)$request->sort_order : 1;
        $blog->is_active = $request->has('is_active') ? (bool)$request->is_active : false;

        foreach (['seo_title', 'meta_description', 'focus_keyword', 'secondary_keywords', 'featured_image_alt', 'author_name', 'canonical_url'] as $seoCol) {
            if (Schema::hasColumn('blogs', $seoCol)) {
                $blog->{$seoCol} = $request->input($seoCol);
            }
        }

        $blog->save();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated successfully!');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->image && File::exists(public_path($blog->image))) {
            File::delete(public_path($blog->image));
        }
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post deleted successfully!');
    }
}
