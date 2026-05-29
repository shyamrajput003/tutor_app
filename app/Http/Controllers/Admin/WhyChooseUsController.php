<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyChooseUs;
use App\Models\WhyChooseFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WhyChooseUsController extends Controller
{
    public function index()
    {
        $whyChooseUs = WhyChooseUs::with('features')->first();
        return view('admin.why-choose-us.index', compact('whyChooseUs'));
    }
    
    public function update(Request $request)
    {
        $request->validate([
            // Images
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'second_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'shape_1' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'shape_2' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'shape_3' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'shape_4' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'shape_5' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'shape_6' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'shape_7' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'title_shape_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'client_image_1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'client_image_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'client_image_3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            
            // Text fields
            'tagline' => 'nullable|string|max:255',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'instructor_count' => 'nullable|string|max:50',
            'instructor_text' => 'nullable|string|max:255',
        ]);
        
        try {
            $whyChooseUs = WhyChooseUs::first();
            if (!$whyChooseUs) {
                $whyChooseUs = new WhyChooseUs();
            }
            
            // Handle all image uploads
            $imageFields = [
                'main_image', 'second_image', 'shape_1', 'shape_2', 'shape_3', 
                'shape_4', 'shape_5', 'shape_6', 'shape_7', 'title_shape_image',
                'client_image_1', 'client_image_2', 'client_image_3'
            ];
            
            foreach ($imageFields as $field) {
                if ($request->hasFile($field)) {
                    if ($whyChooseUs->$field && Storage::disk('uploads')->exists($whyChooseUs->$field)) {
                        Storage::disk('uploads')->delete($whyChooseUs->$field);
                    }
                    
                    $file = $request->file($field);
                    $filename = $field . '-' . time() . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('why-choose-us', $filename, 'uploads');
                    $whyChooseUs->$field = $path;
                }
            }
            
            // Update text fields
            $textFields = ['tagline', 'title', 'description', 'button_text', 'button_link', 'instructor_count', 'instructor_text'];
            foreach ($textFields as $field) {
                if ($request->has($field)) {
                    $whyChooseUs->$field = $request->$field;
                }
            }
            
            $whyChooseUs->is_active = $request->has('is_active');
            $whyChooseUs->save();
            
            return redirect()->route('admin.why-choose-us.index')
                ->with('success', 'Why Choose Us section updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    // Feature Management
    public function storeFeature(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'sort_order' => 'integer'
        ]);
        
        try {
            $whyChooseUs = WhyChooseUs::first();
            if (!$whyChooseUs) {
                return redirect()->back()->with('error', 'Please save main section first');
            }
            
            $feature = new WhyChooseFeature();
            $feature->why_choose_us_id = $whyChooseUs->id;
            $feature->title = $request->title;
            $feature->description = $request->description;
            $feature->sort_order = $request->sort_order ?? 0;
            $feature->is_active = $request->has('is_active');
            
            if ($request->hasFile('icon')) {
                $file = $request->file('icon');
                $filename = 'feature-icon-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('why-choose-us/features', $filename, 'uploads');
                $feature->icon = $path;
            }
            
            $feature->save();
            
            return redirect()->route('admin.why-choose-us.index')
                ->with('success', 'Feature added successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to add feature: ' . $e->getMessage());
        }
    }
    
    public function updateFeature(Request $request, $id)
    {
        $feature = WhyChooseFeature::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'sort_order' => 'integer'
        ]);
        
        try {
            $feature->title = $request->title;
            $feature->description = $request->description;
            $feature->sort_order = $request->sort_order ?? 0;
            $feature->is_active = $request->has('is_active');
            
            if ($request->hasFile('icon')) {
                if ($feature->icon && Storage::disk('uploads')->exists($feature->icon)) {
                    Storage::disk('uploads')->delete($feature->icon);
                }
                
                $file = $request->file('icon');
                $filename = 'feature-icon-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('why-choose-us/features', $filename, 'uploads');
                $feature->icon = $path;
            }
            
            $feature->save();
            
            return redirect()->route('admin.why-choose-us.index')
                ->with('success', 'Feature updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update feature: ' . $e->getMessage());
        }
    }
    
    public function deleteFeature($id)
    {
        try {
            $feature = WhyChooseFeature::findOrFail($id);
            
            if ($feature->icon && Storage::disk('uploads')->exists($feature->icon)) {
                Storage::disk('uploads')->delete($feature->icon);
            }
            
            $feature->delete();
            
            return response()->json(['success' => true, 'message' => 'Feature deleted successfully!']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    public function removeImage($field)
    {
        try {
            $whyChooseUs = WhyChooseUs::first();
            if (!$whyChooseUs) {
                return response()->json(['success' => false, 'message' => 'No data found']);
            }
            
            $allowedFields = [
                'main_image', 'second_image', 'shape_1', 'shape_2', 'shape_3', 
                'shape_4', 'shape_5', 'shape_6', 'shape_7', 'title_shape_image',
                'client_image_1', 'client_image_2', 'client_image_3'
            ];
            
            if (!in_array($field, $allowedFields)) {
                return response()->json(['success' => false, 'message' => 'Invalid field']);
            }
            
            if ($whyChooseUs->$field && Storage::disk('uploads')->exists($whyChooseUs->$field)) {
                Storage::disk('uploads')->delete($whyChooseUs->$field);
            }
            
            $whyChooseUs->$field = null;
            $whyChooseUs->save();
            
            return response()->json(['success' => true, 'message' => 'Image removed successfully']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}