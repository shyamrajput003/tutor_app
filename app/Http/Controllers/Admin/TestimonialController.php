<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::query();
        
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('feedback', 'like', '%' . $request->search . '%');
        }
        
        if ($request->status !== null && $request->status != '') {
            $query->where('is_active', $request->status == 'active');
        }
        
        if ($request->featured !== null && $request->featured != '') {
            $query->where('is_featured', $request->featured == 'yes');
        }
        
        if ($request->rating) {
            $query->where('rating', $request->rating);
        }
        
        $testimonials = $query->orderBy('sort_order')
                              ->orderBy('id', 'desc')
                              ->paginate(10);
        
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'feedback' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'icon_class' => 'nullable|string|max:100',
            'linkedin' => 'nullable|url|max:255',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer'
        ]);

        try {
            $testimonial = new Testimonial();
            $testimonial->name = $request->name;
            $testimonial->designation = $request->designation;
            $testimonial->feedback = $request->feedback;
            $testimonial->rating = $request->rating;
            $testimonial->icon_class = $request->icon_class ?? 'icon-graduation-cap';
            $testimonial->linkedin = $request->linkedin;
            $testimonial->facebook = $request->facebook;
            $testimonial->twitter = $request->twitter;
            $testimonial->instagram = $request->instagram;
            $testimonial->is_active = $request->has('is_active');
            $testimonial->is_featured = $request->has('is_featured');
            $testimonial->sort_order = $request->sort_order ?? 0;
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = 'testimonial-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('testimonials', $filename, 'uploads');
                $testimonial->image = $path;
            }
            
            $testimonial->save();
            
            return redirect()->route('admin.testimonials.index')
                ->with('success', 'Testimonial created successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create testimonial: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'feedback' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'icon_class' => 'nullable|string|max:100',
            'linkedin' => 'nullable|url|max:255',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer'
        ]);

        try {
            $testimonial->name = $request->name;
            $testimonial->designation = $request->designation;
            $testimonial->feedback = $request->feedback;
            $testimonial->rating = $request->rating;
            $testimonial->icon_class = $request->icon_class ?? 'icon-graduation-cap';
            $testimonial->linkedin = $request->linkedin;
            $testimonial->facebook = $request->facebook;
            $testimonial->twitter = $request->twitter;
            $testimonial->instagram = $request->instagram;
            $testimonial->is_active = $request->has('is_active');
            $testimonial->is_featured = $request->has('is_featured');
            $testimonial->sort_order = $request->sort_order ?? 0;
            
            // Handle image upload
            if ($request->hasFile('image')) {
                if ($testimonial->image && Storage::disk('uploads')->exists($testimonial->image)) {
                    Storage::disk('uploads')->delete($testimonial->image);
                }
                $file = $request->file('image');
                $filename = 'testimonial-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('testimonials', $filename, 'uploads');
                $testimonial->image = $path;
            }
            
            $testimonial->save();
            
            return redirect()->route('admin.testimonials.index')
                ->with('success', 'Testimonial updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update testimonial: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $testimonial = Testimonial::findOrFail($id);
            
            if ($testimonial->image && Storage::disk('uploads')->exists($testimonial->image)) {
                Storage::disk('uploads')->delete($testimonial->image);
            }
            
            $testimonial->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Testimonial deleted successfully!'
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
            $testimonial = Testimonial::findOrFail($id);
            $testimonial->is_active = !$testimonial->is_active;
            $testimonial->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'is_active' => $testimonial->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function removeImage($id)
    {
        try {
            $testimonial = Testimonial::findOrFail($id);
            
            if ($testimonial->image && Storage::disk('uploads')->exists($testimonial->image)) {
                Storage::disk('uploads')->delete($testimonial->image);
            }
            
            $testimonial->image = null;
            $testimonial->save();
            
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
            'ids.*' => 'exists:testimonials,id',
            'action' => 'required|in:delete,activate,inactivate'
        ]);
        
        try {
            switch ($request->action) {
                case 'delete':
                    $testimonials = Testimonial::whereIn('id', $request->ids)->get();
                    foreach ($testimonials as $testimonial) {
                        if ($testimonial->image && Storage::disk('uploads')->exists($testimonial->image)) {
                            Storage::disk('uploads')->delete($testimonial->image);
                        }
                        $testimonial->delete();
                    }
                    $message = 'Testimonials deleted successfully!';
                    break;
                    
                case 'activate':
                    Testimonial::whereIn('id', $request->ids)->update(['is_active' => true]);
                    $message = 'Testimonials activated successfully!';
                    break;
                    
                case 'inactivate':
                    Testimonial::whereIn('id', $request->ids)->update(['is_active' => false]);
                    $message = 'Testimonials inactivated successfully!';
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