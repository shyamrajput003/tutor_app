<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SlidingText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlidingTextController extends Controller
{
    public function index(Request $request)
    {
        $query = SlidingText::query();
        
        if ($request->search) {
            $query->where('text', 'like', '%' . $request->search . '%');
        }
        
        if ($request->status !== null && $request->status != '') {
            $query->where('is_active', $request->status == 'active');
        }
        
        $slidingTexts = $query->orderBy('sort_order')->paginate(10);
        
        return view('admin.sliding-texts.index', compact('slidingTexts'));
    }

    public function create()
    {
        return view('admin.sliding-texts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:255',
            'hover_text' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'link' => 'nullable|url|max:255',
            'sort_order' => 'integer',
            'is_active' => 'boolean'
        ]);

        try {
            $slidingText = new SlidingText();
            $slidingText->text = $request->text;
            $slidingText->hover_text = $request->hover_text;
            $slidingText->link = $request->link;
            $slidingText->sort_order = $request->sort_order ?? 0;
            $slidingText->is_active = $request->has('is_active');
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = 'sliding-text-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('sliding-texts', $filename, 'uploads');
                $slidingText->image = $path;
            }
            
            $slidingText->save();
            
            return redirect()->route('admin.sliding-texts.index')
                ->with('success', 'Sliding text added successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to add: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $slidingText = SlidingText::findOrFail($id);
        return view('admin.sliding-texts.edit', compact('slidingText'));
    }

    public function update(Request $request, $id)
    {
        $slidingText = SlidingText::findOrFail($id);
        
        $request->validate([
            'text' => 'required|string|max:255',
            'hover_text' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'link' => 'nullable|url|max:255',
            'sort_order' => 'integer',
            'is_active' => 'boolean'
        ]);

        try {
            $slidingText->text = $request->text;
            $slidingText->hover_text = $request->hover_text;
            $slidingText->link = $request->link;
            $slidingText->sort_order = $request->sort_order ?? 0;
            $slidingText->is_active = $request->has('is_active');
            
            // Handle image upload
            if ($request->hasFile('image')) {
                if ($slidingText->image && Storage::disk('uploads')->exists($slidingText->image)) {
                    Storage::disk('uploads')->delete($slidingText->image);
                }
                $file = $request->file('image');
                $filename = 'sliding-text-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('sliding-texts', $filename, 'uploads');
                $slidingText->image = $path;
            }
            
            $slidingText->save();
            
            return redirect()->route('admin.sliding-texts.index')
                ->with('success', 'Sliding text updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $slidingText = SlidingText::findOrFail($id);
            
            if ($slidingText->image && Storage::disk('uploads')->exists($slidingText->image)) {
                Storage::disk('uploads')->delete($slidingText->image);
            }
            
            $slidingText->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Sliding text deleted successfully!'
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
            $slidingText = SlidingText::findOrFail($id);
            $slidingText->is_active = !$slidingText->is_active;
            $slidingText->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'is_active' => $slidingText->is_active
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
            $slidingText = SlidingText::findOrFail($id);
            
            if ($slidingText->image && Storage::disk('uploads')->exists($slidingText->image)) {
                Storage::disk('uploads')->delete($slidingText->image);
            }
            
            $slidingText->image = null;
            $slidingText->save();
            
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
}