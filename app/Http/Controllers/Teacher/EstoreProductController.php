<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\EstoreProduct;
use App\Models\EstoreClassSubject;
use App\Models\EstorePayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class EstoreProductController extends Controller
{
    /**
     * Get the currently authenticated teacher
     */
    protected function getTeacher()
    {
        return Auth::user();
    }

    public function index(Request $request)
    {
        $query = EstoreProduct::query();

        // Filter by current teacher
        $query->where('user_id', $this->getTeacher()->id);

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('class')) {
            $query->where('class', $request->class);
        }

        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%' . $request->subject . '%');
        }

        if ($request->filled('status')) {
            if ($request->status == 'active') {
                $query->where('status', true);
            } elseif ($request->status == 'inactive') {
                $query->where('status', false);
            }
        }

        if ($request->filled('price_type')) {
            $query->where('pricing_type', $request->price_type);
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        $classes = EstoreClassSubject::active()->orderBy('sort_order')->get();

        $allSubjects = [];
        foreach ($classes as $class) {
            $subjects = is_array($class->subjects) ? $class->subjects : json_decode($class->subjects, true);
            if ($subjects) {
                $allSubjects = array_merge($allSubjects, $subjects);
            }
        }
        $subjects = array_unique($allSubjects);

        return view('teacher.estore.index', compact('products', 'classes', 'subjects'));
    }

    /**
     * Admin: list payments for a product (AJAX modal).
     */
    public function payments(EstoreProduct $product)
    {
        // Ensure the product belongs to the current teacher
        if ($product->user_id !== $this->getTeacher()->id) {
            abort(403);
        }

        $payments = EstorePayment::where('product_id', $product->id)
            ->latest('id')
            ->limit(200)
            ->get();

        $userIds = $payments->pluck('user_id')->filter()->unique()->values();
        $users = $userIds->isEmpty()
            ? collect()
            : User::whereIn('id', $userIds)->get(['id', 'name', 'email', 'phone'])->keyBy('id');

        $summary = [
            'total' => $payments->count(),
            'success' => $payments->where('status', 'success')->count(),
            'pending' => $payments->where('status', 'pending')->count(),
            'failed' => $payments->where('status', 'failed')->count(),
            'success_amount' => (float) $payments->where('status', 'success')->sum('amount'),
        ];

        return response()->json([
            'success' => true,
            'html' => view('teacher.estore.payments-table', compact('product', 'payments', 'users', 'summary'))->render(),
        ]);
    }

    public function create()
    {
        $classes = EstoreClassSubject::active()->orderBy('sort_order')->get();
        return view('teacher.estore.create', compact('classes'));
    }

    public function getSubjectsByClass($className)
    {
        $class = EstoreClassSubject::where('class_name', $className)->first();

        if ($class && $class->subjects) {
            return response()->json([
                'success' => true,
                'subjects' => $class->subjects
            ]);
        }

        return response()->json([
            'success' => false,
            'subjects' => []
        ]);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->except(['images', 'pdf_file', 'excel_files', '_token', 'uploaded_pdfs']);

            // Set pricing
            if ($data['pricing_type'] == 'free') {
                $data['price'] = 0;
            }

            // Associate with current teacher
            $data['user_id'] = $this->getTeacher()->id;

            // Handle multiple images upload
            $uploadedImages = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('estore/images', 'uploads');
                    $uploadedImages[] = $path;
                }
                $data['images'] = json_encode($uploadedImages);
            }

            // Handle PDF upload (from AJAX - already uploaded)
            if ($request->has('uploaded_pdfs') && !empty($request->uploaded_pdfs)) {
                $uploadedPdfs = json_decode($request->uploaded_pdfs, true);
                if (is_array($uploadedPdfs) && !empty($uploadedPdfs)) {
                    $data['pdf_files'] = json_encode(array_values($uploadedPdfs));
                }
            }

            // Handle multiple Excel upload
            $uploadedExcels = [];
            if ($request->hasFile('excel_files')) {
                foreach ($request->file('excel_files') as $excel) {
                    $path = $excel->store('estore/excel', 'uploads');
                    $uploadedExcels[] = $path;
                }
                $data['excel_files'] = json_encode($uploadedExcels);
            }

            // Create product
            EstoreProduct::create($data);

            DB::commit();

            $message = 'Product created successfully!';
            if (count($uploadedImages) > 0) $message .= ' ' . count($uploadedImages) . ' images uploaded.';
            if (!empty($uploadedPdfs)) $message .= ' ' . count($uploadedPdfs) . ' PDFs uploaded.';
            if (count($uploadedExcels) > 0) $message .= ' ' . count($uploadedExcels) . ' Excel files uploaded.';

            return redirect()->route('teacher.estore.index')->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Product creation failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to create product: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(EstoreProduct $product)
    {
        // Ensure the product belongs to the current teacher
        if ($product->user_id !== $this->getTeacher()->id) {
            abort(403);
        }

        $classes = EstoreClassSubject::active()->orderBy('sort_order')->get();
        $selectedClassSubjects = [];

        if ($product->class) {
            $classData = EstoreClassSubject::where('class_name', $product->class)->first();
            if ($classData) {
                $selectedClassSubjects = $classData->subjects ?? [];
            }
        }

        return view('teacher.estore.edit', compact('product', 'classes', 'selectedClassSubjects'));
    }

    public function update(Request $request, EstoreProduct $product)
    {
        // Ensure the product belongs to the current teacher
        if ($product->user_id !== $this->getTeacher()->id) {
            abort(403);
        }

        DB::beginTransaction();
        try {
            $data = $request->except(['images', 'pdf_file', 'excel_files',
                                      'delete_images', 'delete_excel_files',
                                      '_method', '_token', 'uploaded_pdfs', 'deleted_pdfs']);

            if ($data['pricing_type'] == 'free') {
                $data['price'] = 0;
            }

            // Get current files
            $currentImages = $product->images_array;
            $currentPdfs = $product->pdf_files_array;
            $currentExcels = $product->excel_files_array;

            // Handle images deletion
            if ($request->has('delete_images')) {
                foreach ($request->delete_images as $deleteImage) {
                    if (in_array($deleteImage, $currentImages)) {
                        if (Storage::disk('uploads')->exists($deleteImage)) {
                            Storage::disk('uploads')->delete($deleteImage);
                        }
                        $currentImages = array_diff($currentImages, [$deleteImage]);
                    }
                }
                $data['images'] = json_encode(array_values($currentImages));
            }

            // Handle new images upload
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('estore/images', 'uploads');
                    $currentImages[] = $path;
                }
                $data['images'] = json_encode(array_values($currentImages));
            }

            // Handle PDFs - Remove deleted ones
            if ($request->has('deleted_pdfs') && !empty($request->deleted_pdfs)) {
                $deletedPdfs = json_decode($request->deleted_pdfs, true);
                foreach ($deletedPdfs as $deletePdf) {
                    if (in_array($deletePdf, $currentPdfs)) {
                        if (Storage::disk('uploads')->exists($deletePdf)) {
                            Storage::disk('uploads')->delete($deletePdf);
                        }
                        $currentPdfs = array_diff($currentPdfs, $deletePdf);
                    }
                }
            }

            // Handle new PDFs upload (from AJAX)
            if ($request->has('uploaded_pdfs') && !empty($request->uploaded_pdfs)) {
                $newPdfs = json_decode($request->uploaded_pdfs, true);
                // Get the originally loaded PDFs (without deleted ones)
                $originalPdfs = $product->pdf_files_array;

                // Filter out deleted PDFs from original
                if ($request->has('deleted_pdfs') && !empty($request->deleted_pdfs)) {
                    $deletedPdfs = json_decode($request->deleted_pdfs, true);
                    $originalPdfs = array_diff($originalPdfs, $deletedPdfs);
                }

                // Merge original PDFs with newly uploaded ones
                $allPdfs = array_merge($originalPdfs, $newPdfs);
                $data['pdf_files'] = json_encode(array_values(array_unique($allPdfs)));
            } else if (!isset($data['pdf_files'])) {
                // Keep existing PDFs if no changes, but remove deleted ones
                if ($request->has('deleted_pdfs') && !empty($request->deleted_pdfs)) {
                    $deletedPdfs = json_decode($request->deleted_pdfs, true);
                    $currentPdfs = array_diff($currentPdfs, $deletedPdfs);
                    $data['pdf_files'] = json_encode(array_values($currentPdfs));
                } else {
                    $data['pdf_files'] = $product->pdf_files;
                }
            }

            // Handle Excels deletion
            if ($request->has('delete_excel_files')) {
                foreach ($request->delete_excel_files as $deleteExcel) {
                    if (in_array($deleteExcel, $currentExcels)) {
                        if (Storage::disk('uploads')->exists($deleteExcel)) {
                            Storage::disk('uploads')->delete($deleteExcel);
                        }
                        $currentExcels = array_diff($currentExcels, [$deleteExcel]);
                    }
                }
                $data['excel_files'] = json_encode(array_values($currentExcels));
            }

            // Handle new Excels upload
            if ($request->hasFile('excel_files')) {
                foreach ($request->file('excel_files') as $excel) {
                    $path = $excel->store('estore/excel', 'uploads');
                    $currentExcels[] = $path;
                }
                $data['excel_files'] = json_encode(array_values($currentExcels));
            }

            $product->update($data);

            DB::commit();

            return redirect()->route('teacher.estore.index')
                ->with('success', 'Product updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Product update failed: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());

            return redirect()->back()
                ->with('error', 'Failed to update product: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(EstoreProduct $product)
    {
        // Ensure the product belongs to the current teacher
        if ($product->user_id !== $this->getTeacher()->id) {
            abort(403);
        }

        DB::beginTransaction();
        try {
            // Delete all images
            foreach ($product->images_array as $image) {
                if (Storage::disk('uploads')->exists($image)) {
                    Storage::disk('uploads')->delete($image);
                }
            }

            // Delete all PDFs
            foreach ($product->pdf_files_array as $pdf) {
                if (Storage::disk('uploads')->exists($pdf)) {
                    Storage::disk('uploads')->delete($pdf);
                }
            }

            // Delete all Excels
            foreach ($product->excel_files_array as $excel) {
                if (Storage::disk('uploads')->exists($excel)) {
                    Storage::disk('uploads')->delete($excel);
                }
            }

            $product->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete product.'
            ], 500);
        }
    }

    public function toggleStatus(EstoreProduct $product)
    {
        // Ensure the product belongs to the current teacher
        if ($product->user_id !== $this->getTeacher()->id) {
            abort(403);
        }

        $product->update(['status' => !$product->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated!',
            'status' => $product->status
        ]);
    }

    public function show(EstoreProduct $product)
    {
        // Ensure the product belongs to the current teacher
        if ($product->user_id !== $this->getTeacher()->id) {
            abort(403);
        }

        return view('teacher.estore.show', compact('product'));
    }

    public function uploadPdf(Request $request)
    {
        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');

                // Validate file
                if (!$file->isValid()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Invalid file upload'
                    ]);
                }

                // Generate unique filename to prevent conflicts
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('estore/pdf', $filename, 'uploads');

                if (!$path) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Failed to store file'
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'path' => $path,
                    'name' => $file->getClientOriginalName(),
                    'tempId' => time()
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'No file uploaded'
            ]);

        } catch (\Exception $e) {
            \Log::error('PDF Upload Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}