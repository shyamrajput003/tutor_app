<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EstoreClassSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EstoreClassSubjectController extends Controller
{
    /**
     * Display list of classes with subjects
     */
    public function index(Request $request)
    {
        $classes = EstoreClassSubject::orderBy('sort_order')->get();
        
        // If AJAX request, return JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'classes' => $classes
            ]);
        }
        
        return view('admin.estore.class-subjects', compact('classes'));
    }
    
    /**
     * Store a new class
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'class_name' => 'required|string|max:100|unique:estore_class_subjects,class_name',
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'required|string|max:100',
            'sort_order' => 'nullable|integer',
            'status' => 'nullable|boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $class = EstoreClassSubject::create([
                'class_name' => $request->class_name,
                'subjects' => $request->subjects,
                'sort_order' => $request->sort_order ?? EstoreClassSubject::max('sort_order') + 1,
                'status' => $request->status ?? true
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Class added successfully!',
                'class' => $class
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add class: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update class and subjects
     */
    public function update(Request $request, $id)
    {
        $class = EstoreClassSubject::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'class_name' => 'required|string|max:100|unique:estore_class_subjects,class_name,' . $id,
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'required|string|max:100',
            'sort_order' => 'nullable|integer',
            'status' => 'nullable|boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $class->update([
                'class_name' => $request->class_name,
                'subjects' => $request->subjects,
                'sort_order' => $request->sort_order ?? $class->sort_order,
                'status' => $request->status ?? $class->status
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Class updated successfully!',
                'class' => $class
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update class: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Delete a class
     */
    public function destroy($id)
    {
        $class = EstoreClassSubject::findOrFail($id);
        
        // Check if class is being used in products
        $productCount = \App\Models\EstoreProduct::where('class', $class->class_name)->count();
        
        if ($productCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete this class. It is being used by {$productCount} product(s)."
            ], 400);
        }
        
        try {
            $class->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Class deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete class: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Add a subject to existing class
     */
    public function addSubject(Request $request, $classId)
    {
        $class = EstoreClassSubject::findOrFail($classId);
        
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:100'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $subjects = $class->subjects ?? [];
        
        // Check if subject already exists
        if (in_array($request->subject, $subjects)) {
            return response()->json([
                'success' => false,
                'message' => 'Subject already exists in this class.'
            ], 400);
        }
        
        $subjects[] = $request->subject;
        
        try {
            $class->update(['subjects' => $subjects]);
            
            return response()->json([
                'success' => true,
                'message' => 'Subject added successfully!',
                'subjects' => $subjects
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add subject: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Remove subject from class
     */
    public function removeSubject(Request $request, $classId)
    {
        $class = EstoreClassSubject::findOrFail($classId);
        
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:100'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $subjects = $class->subjects ?? [];
        
        // Check if subject exists
        if (!in_array($request->subject, $subjects)) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found in this class.'
            ], 400);
        }
        
        // Remove subject
        $subjects = array_values(array_filter($subjects, function($sub) use ($request) {
            return $sub !== $request->subject;
        }));
        
        // Check if class would have no subjects
        if (count($subjects) == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Class must have at least one subject.'
            ], 400);
        }
        
        try {
            $class->update(['subjects' => $subjects]);
            
            return response()->json([
                'success' => true,
                'message' => 'Subject removed successfully!',
                'subjects' => $subjects
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove subject: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update sort order
     */
    public function updateSortOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'orders' => 'required|array',
            'orders.*.id' => 'required|exists:estore_class_subjects,id',
            'orders.*.sort_order' => 'required|integer'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            foreach ($request->orders as $order) {
                EstoreClassSubject::where('id', $order['id'])
                    ->update(['sort_order' => $order['sort_order']]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Sort order updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update sort order.'
            ], 500);
        }
    }
}