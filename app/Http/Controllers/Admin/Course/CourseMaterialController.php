<?php

namespace App\Http\Controllers\Admin\Course;

use App\Http\Controllers\Controller;
use App\Models\Admin\Course\Course;
use App\Models\Admin\Course\CourseMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseMaterialController extends Controller
{
    // Store new material
    public function store(Request $request, Course $course)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file' => 'required|mimes:pdf|max:10240', // 10MB max
            'access_type' => 'required|in:free,paid,enrolled',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'file.mimes' => 'Only PDF files are allowed.',
            'file.max' => 'PDF file size should not exceed 10MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                
                // Generate unique filename
                $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('courses/materials', $fileName, 'public');
                
                $material = CourseMaterial::create([
                    'course_id' => $course->id,
                    'title' => $request->title,
                    'description' => $request->description,
                    'file_path' => $filePath,
                    'file_name' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                    'access_type' => $request->access_type,
                    'sort_order' => $request->sort_order ?? 0,
                    'is_active' => true
                ]);

                DB::commit();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Material added successfully!',
                    'material' => $material,
                    'html' => view('admin.courses.partials.material-item', compact('material'))->render()
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'File upload failed.'
            ], 400);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to add material. Please try again.'
            ], 500);
        }
    }

    // Update material
    public function update(Request $request, Course $course, CourseMaterial $material)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file' => 'nullable|mimes:pdf|max:10240',
            'access_type' => 'required|in:free,paid,enrolled',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'access_type' => $request->access_type,
                'sort_order' => $request->sort_order ?? 0,
                'is_active' => $request->is_active
            ];

            // Handle file upload if new file provided
            if ($request->hasFile('file')) {
                // Delete old file
                $material->deleteFile();
                
                $file = $request->file('file');
                $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('courses/materials', $fileName, 'public');
                
                $data['file_path'] = $filePath;
                $data['file_name'] = $file->getClientOriginalName();
                $data['file_size'] = $file->getSize();
            }

            $material->update($data);

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Material updated successfully!',
                'material' => $material->fresh()
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update material. Please try again.'
            ], 500);
        }
    }

    // Delete material
    public function destroy(Course $course, CourseMaterial $material)
    {
        DB::beginTransaction();
        try {
            // Delete the file from storage
            $material->deleteFile();
            
            // Delete the record
            $material->delete();

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Material deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete material. Please try again.'
            ], 500);
        }
    }

    // Download material
    public function download(Course $course, CourseMaterial $material)
    {
        if (!$material->is_active) {
            return redirect()->back()->with('error', 'This material is not available.');
        }

        $filePath = storage_path('app/public/' . $material->file_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        // Increment download count
        $material->incrementDownloadCount();
        
        return response()->download($filePath, $material->file_name);
    }

    // Reorder materials
    public function reorder(Request $request, Course $course)
    {
        $validator = Validator::make($request->all(), [
            'materials' => 'required|array',
            'materials.*.id' => 'required|exists:course_materials,id',
            'materials.*.sort_order' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            foreach ($request->materials as $item) {
                CourseMaterial::where('id', $item['id'])
                    ->where('course_id', $course->id)
                    ->update(['sort_order' => $item['sort_order']]);
            }

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Materials reordered successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to reorder materials. Please try again.'
            ], 500);
        }
    }

    // Toggle material status
    public function toggleStatus(Course $course, CourseMaterial $material)
    {
        try {
            $material->update(['is_active' => !$material->is_active]);
            
            return response()->json([
                'success' => true,
                'message' => 'Material status updated successfully!',
                'is_active' => $material->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status. Please try again.'
            ], 500);
        }
    }

    public function edit(Course $course, CourseMaterial $material)
    {
        return response()->json([
            'success' => true,
            'material' => $material
        ]);
    }
}