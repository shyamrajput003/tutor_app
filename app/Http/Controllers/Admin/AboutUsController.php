<?php
// app/Http/Controllers/Admin/AboutUsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
    public function index()
    {
        $aboutUs = AboutUs::first();
        return view('admin.about-us.index', compact('aboutUs'));
    }

    public function update(Request $request)
    {
        $request->validate([
            // Left side images
            'left_image_1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'left_image_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'shape_1' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'shape_2' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'left_shape_1' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'img_shape_1' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'experience_box_shape' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'experience_icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            
            // Right side images
            'title_shape_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'mission_icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'vision_icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'live_class_shape' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            
            // Text fields
            'experience_years' => 'nullable|string|max:50',
            'experience_years_text' => 'nullable|string|max:50',
            'experience_text' => 'nullable|string|max:50',
            'awards_count' => 'nullable|string|max:50',
            'awards_text' => 'nullable|string|max:50',
            'tagline' => 'nullable|string|max:255',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'mission_title' => 'nullable|string|max:255',
            'mission_text' => 'nullable|string',
            'vision_title' => 'nullable|string|max:255',
            'vision_text' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'live_class_text' => 'nullable|string|max:100',
        ]);

        try {
            $aboutUs = AboutUs::first();
            if (!$aboutUs) {
                $aboutUs = new AboutUs();
            }
            
            // Handle all image uploads
            $imageFields = [
                'left_image_1', 'left_image_2', 'shape_1', 'shape_2', 
                'left_shape_1', 'img_shape_1', 'experience_box_shape', 
                'experience_icon', 'title_shape_image', 'mission_icon', 
                'vision_icon', 'live_class_shape'
            ];
            
            foreach ($imageFields as $field) {
                if ($request->hasFile($field)) {
                    // Delete old image
                    if ($aboutUs->$field && Storage::disk('uploads')->exists($aboutUs->$field)) {
                        Storage::disk('uploads')->delete($aboutUs->$field);
                    }
                    
                    $file = $request->file($field);
                    $extension = $file->getClientOriginalExtension();
                    $filename = $field . '-' . time() . '.' . $extension;
                    $path = $file->storeAs('about-us', $filename, 'uploads');
                    $aboutUs->$field = $path;
                }
            }
            
            // Update all text fields
            $textFields = [
                'experience_years', 'experience_years_text', 'experience_text',
                'awards_count', 'awards_text', 'tagline', 'title', 'description',
                'mission_title', 'mission_text', 'vision_title', 'vision_text',
                'button_text', 'button_link', 'live_class_text', 'is_active'
            ];
            
            foreach ($textFields as $field) {
                if ($request->has($field)) {
                    $aboutUs->$field = $request->$field;
                }
            }
            
            $aboutUs->is_active = $request->has('is_active');
            $aboutUs->save();
            
            return redirect()->route('admin.about-us.index')
                ->with('success', 'About Us section updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function removeImage($field)
    {
        try {
            $aboutUs = AboutUs::first();
            if (!$aboutUs) {
                return response()->json(['success' => false, 'message' => 'No data found']);
            }
            
            $allowedFields = [
                'left_image_1', 'left_image_2', 'shape_1', 'shape_2', 
                'left_shape_1', 'img_shape_1', 'experience_box_shape', 
                'experience_icon', 'title_shape_image', 'mission_icon', 
                'vision_icon', 'live_class_shape'
            ];
            
            if (!in_array($field, $allowedFields)) {
                return response()->json(['success' => false, 'message' => 'Invalid field']);
            }
            
            if ($aboutUs->$field && Storage::disk('uploads')->exists($aboutUs->$field)) {
                Storage::disk('uploads')->delete($aboutUs->$field);
            }
            
            $aboutUs->$field = null;
            $aboutUs->save();
            
            return response()->json(['success' => true, 'message' => 'Image removed successfully']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}