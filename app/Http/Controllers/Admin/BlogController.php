<?php
// app/Http/Controllers/Admin/BlogController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query();
        
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('short_description', 'like', '%' . $request->search . '%');
        }
        
        if ($request->status !== null && $request->status != '') {
            $query->where('is_active', $request->status == 'active');
        }
        
        if ($request->featured !== null && $request->featured != '') {
            $query->where('is_featured', $request->featured == 'yes');
        }
        
        if ($request->sort) {
            switch ($request->sort) {
                case 'title_asc':
                    $query->orderBy('title', 'asc');
                    break;
                case 'title_desc':
                    $query->orderBy('title', 'desc');
                    break;
                case 'date_asc':
                    $query->orderBy('published_date', 'asc');
                    break;
                case 'date_desc':
                    $query->orderBy('published_date', 'desc');
                    break;
                case 'views_desc':
                    $query->orderBy('views', 'desc');
                    break;
                default:
                    $query->orderBy('sort_order', 'asc')->orderBy('published_date', 'desc');
            }
        } else {
            $query->orderBy('sort_order', 'asc')->orderBy('published_date', 'desc');
        }
        
        $blogs = $query->paginate(10);
        
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:blogs,title',
            'short_description' => 'nullable|string',
            'content' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'author_name' => 'nullable|string|max:255',
            'author_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'author_designation' => 'nullable|string|max:255',
            'published_date' => 'nullable|date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255'
        ]);

        try {
            $blog = new Blog();
            $blog->title = $request->title;
            $blog->slug = Str::slug($request->title);
            $blog->short_description = $request->short_description;
            $blog->content = $request->content;
            $blog->author_name = $request->author_name;
            $blog->author_designation = $request->author_designation;
            $blog->published_date = $request->published_date ?? now();
            $blog->is_featured = $request->has('is_featured');
            $blog->is_active = $request->has('is_active');
            $blog->sort_order = $request->sort_order ?? 0;
            $blog->meta_title = $request->meta_title;
            $blog->meta_description = $request->meta_description;
            $blog->meta_keywords = $request->meta_keywords;
            
            // Handle featured image
            if ($request->hasFile('featured_image')) {
                $file = $request->file('featured_image');
                $filename = 'blog-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('blogs', $filename, 'uploads');
                $blog->featured_image = $path;
            }
            
            // Handle author image
            if ($request->hasFile('author_image')) {
                $file = $request->file('author_image');
                $filename = 'author-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('blogs/authors', $filename, 'uploads');
                $blog->author_image = $path;
            }
            
            $blog->save();
            
            return redirect()->route('admin.blogs.index')
                ->with('success', 'Blog created successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create blog: ' . $e->getMessage())
                ->withInput();
        }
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
            'title' => 'required|string|max:255|unique:blogs,title,' . $id,
            'short_description' => 'nullable|string',
            'content' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'author_name' => 'nullable|string|max:255',
            'author_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'author_designation' => 'nullable|string|max:255',
            'published_date' => 'nullable|date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255'
        ]);

        try {
            $blog->title = $request->title;
            if ($blog->isDirty('title')) {
                $blog->slug = Str::slug($request->title);
            }
            $blog->short_description = $request->short_description;
            $blog->content = $request->content;
            $blog->author_name = $request->author_name;
            $blog->author_designation = $request->author_designation;
            $blog->published_date = $request->published_date;
            $blog->is_featured = $request->has('is_featured');
            $blog->is_active = $request->has('is_active');
            $blog->sort_order = $request->sort_order ?? 0;
            $blog->meta_title = $request->meta_title;
            $blog->meta_description = $request->meta_description;
            $blog->meta_keywords = $request->meta_keywords;
            
            // Handle featured image
            if ($request->hasFile('featured_image')) {
                if ($blog->featured_image && Storage::disk('uploads')->exists($blog->featured_image)) {
                    Storage::disk('uploads')->delete($blog->featured_image);
                }
                $file = $request->file('featured_image');
                $filename = 'blog-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('blogs', $filename, 'uploads');
                $blog->featured_image = $path;
            }
            
            // Handle author image
            if ($request->hasFile('author_image')) {
                if ($blog->author_image && Storage::disk('uploads')->exists($blog->author_image)) {
                    Storage::disk('uploads')->delete($blog->author_image);
                }
                $file = $request->file('author_image');
                $filename = 'author-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('blogs/authors', $filename, 'uploads');
                $blog->author_image = $path;
            }
            
            $blog->save();
            
            return redirect()->route('admin.blogs.index')
                ->with('success', 'Blog updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update blog: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            
            // Delete images
            if ($blog->featured_image && Storage::disk('uploads')->exists($blog->featured_image)) {
                Storage::disk('uploads')->delete($blog->featured_image);
            }
            if ($blog->author_image && Storage::disk('uploads')->exists($blog->author_image)) {
                Storage::disk('uploads')->delete($blog->author_image);
            }
            
            $blog->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Blog deleted successfully!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function toggleStatus($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $blog->is_active = !$blog->is_active;
            $blog->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'is_active' => $blog->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function removeImage($id, $type)
    {
        try {
            $blog = Blog::findOrFail($id);
            $field = $type == 'featured' ? 'featured_image' : 'author_image';
            
            if ($blog->$field && Storage::disk('uploads')->exists($blog->$field)) {
                Storage::disk('uploads')->delete($blog->$field);
            }
            
            $blog->$field = null;
            $blog->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Image removed successfully!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function bulkAction(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:blogs,id',
            'action' => 'required|in:delete,activate,inactivate'
        ]);
        
        try {
            switch ($request->action) {
                case 'delete':
                    $blogs = Blog::whereIn('id', $request->ids)->get();
                    foreach ($blogs as $blog) {
                        if ($blog->featured_image && Storage::disk('uploads')->exists($blog->featured_image)) {
                            Storage::disk('uploads')->delete($blog->featured_image);
                        }
                        if ($blog->author_image && Storage::disk('uploads')->exists($blog->author_image)) {
                            Storage::disk('uploads')->delete($blog->author_image);
                        }
                        $blog->delete();
                    }
                    $message = 'Blogs deleted successfully!';
                    break;
                    
                case 'activate':
                    Blog::whereIn('id', $request->ids)->update(['is_active' => true]);
                    $message = 'Blogs activated successfully!';
                    break;
                    
                case 'inactivate':
                    Blog::whereIn('id', $request->ids)->update(['is_active' => false]);
                    $message = 'Blogs inactivated successfully!';
                    break;
                    
                default:
                    return response()->json(['success' => false, 'message' => 'Invalid action'], 422);
            }
            
            return response()->json(['success' => true, 'message' => $message]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}