<?php

namespace App\Http\Controllers\Admin\Course;

use App\Http\Controllers\Controller;
use App\Models\Admin\Course\CourseSubcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseSubcategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subcategory = CourseSubcategory::findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Force delete all related courses (if any)
            foreach ($subcategory->courses as $course) {
                $course->forceDelete();
            }

            // Force delete the subcategory
            $subcategory->forceDelete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Subcategory and all related data permanently deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete subcategory. Please try again.'
            ], 500);
        }
    }
}
