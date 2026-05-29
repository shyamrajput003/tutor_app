<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\EstoreProduct;
use App\Models\EstoreClassSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\EstorePayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class EstoreController extends Controller
{
    /**
     * Display listing of products
     */
    public function index(Request $request)
    {
        $query = EstoreProduct::where('status', true);
        
        // Filter by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        // Filter by class
        if ($request->filled('class')) {
            $query->where('class', trim((string) $request->class));
        }
        
        // Filter by subject
        if ($request->filled('subject')) {
            $query->where('subject', trim((string) $request->subject));
        }
        
        // Filter by price type
        if ($request->filled('price_type')) {
            if ($request->price_type == 'free') {
                $query->where('pricing_type', 'free');
            } elseif ($request->price_type == 'paid') {
                $query->where('pricing_type', 'paid');
            }
        }
        
        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by rating (only if column exists)
        if ($request->filled('rating_filter') && Schema::hasColumn('estore_products', 'avg_rating')) {
            $query->where('avg_rating', '>=', (int) $request->rating_filter);
        }
        
        // Sort
        $sort = $request->get('sort', 'latest');
        if ($sort == 'latest') {
            $query->latest();
        } elseif ($sort == 'oldest') {
            $query->oldest();
        } elseif ($sort == 'price_low') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'price_high') {
            $query->orderBy('price', 'desc');
        } elseif ($sort == 'popular') {
            // Only sort by views_count if the column exists
            if (Schema::hasColumn('estore_products', 'views_count')) {
                $query->orderBy('views_count', 'desc');
            } else {
                $query->latest();
            }
        }
        
        $products = $query->paginate(12)->withQueryString();
        
        // Get all classes for filter
        // Prefer class-subject master; fallback to real values from products (prevents mismatch issues).
        $classes = EstoreClassSubject::active()->orderBy('sort_order')->get();
        if ($classes->isEmpty()) {
            $classes = EstoreProduct::where('status', true)
                ->whereNotNull('class')
                ->select('class')
                ->distinct()
                ->orderBy('class')
                ->get()
                ->map(fn ($row) => (object) ['class_name' => $row->class, 'subjects' => []]);
        }
        
        // Get subjects for filter (use real product data so it always matches filtering).
        $subjectsQuery = EstoreProduct::where('status', true)
            ->whereNotNull('subject');
        if ($request->filled('class')) {
            $subjectsQuery->where('class', trim((string) $request->class));
        }
        $subjects = $subjectsQuery->select('subject')->distinct()->orderBy('subject')->pluck('subject');
        
        // Get recent products for sidebar
        $recentProducts = EstoreProduct::where('status', true)
            ->latest()
            ->limit(4)
            ->get();
        
        // Get max price for slider
        $maxProductPrice = EstoreProduct::where('status', true)
            ->where('pricing_type', 'paid')
            ->max('price') ?? 5000;
        
        return view('frontend.estore.index', compact('products', 'classes', 'subjects', 'recentProducts', 'maxProductPrice'));
    }
    
    /**
     * Legacy URL: /estore/{slug} → /estore/{class}/{subject}/{slug}
     */
    public function showLegacy(string $slug)
    {
        $product = EstoreProduct::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return redirect()->to(estore_show_url($product), 301);
    }

    /**
     * Show product details
     */
    public function show(string $class, string $subject, string $slug)
    {
        $product = EstoreProduct::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $expectedClass = Str::slug($product->class ?? 'all');
        $expectedSubject = Str::slug($product->subject ?? 'all');

        if ($expectedClass !== $class || $expectedSubject !== $subject) {
            return redirect()->to(estore_show_url($product), 301);
        }

        // Increment views
        $product->increment('views_count');

        // Get related products
        $relatedProducts = EstoreProduct::where('status', true)
            ->where('id', '!=', $product->id)
            ->where(function($query) use ($product) {
                $query->where('class', $product->class)
                    ->orWhere('subject', $product->subject);
            })
            ->limit(4)
            ->get();

        return view('frontend.estore.show', compact('product', 'relatedProducts'));
    }
    
    /**
     * Get subjects by class (for AJAX filter)
     */
    public function getSubjectsByClass($className)
    {
        $class = EstoreClassSubject::where('class_name', $className)->first();
        
        if ($class && $class->subjects) {
            $subjects = is_array($class->subjects) ? $class->subjects : json_decode($class->subjects, true);
            return response()->json([
                'success' => true,
                'subjects' => $subjects
            ]);
        }

        // Fallback: get subjects from actual products (prevents mismatch if master data isn't aligned)
        $subjects = EstoreProduct::where('status', true)
            ->where('class', trim((string) $className))
            ->whereNotNull('subject')
            ->select('subject')
            ->distinct()
            ->orderBy('subject')
            ->pluck('subject')
            ->values();
        if ($subjects->isNotEmpty()) {
            return response()->json([
                'success' => true,
                'subjects' => $subjects
            ]);
        }
        
        return response()->json([
            'success' => false,
            'subjects' => []
        ]);
    }

    /**
     * Download PDF file (Supports both single and multiple)
     */
    public function downloadPdf(Request $request, EstoreProduct $product)
    {
        // Check purchase for paid products
        if ($product->pricing_type == 'paid') {
            $hasPurchased = false;
            
            if (Auth::check()) {
                $hasPurchased = EstorePayment::where('user_id', Auth::id())
                    ->where('product_id', $product->id)
                    ->where('status', 'success')
                    ->exists();
            } else {
                $purchasedProducts = session()->get('purchased_products', []);
                $hasPurchased = in_array($product->id, $purchasedProducts);
            }
            
            if (!$hasPurchased) {
                abort(403, 'You need to purchase this product to download.');
            }
        }
        
        $filePath = null;
        $fileName = null;
        
        // Check if specific index is requested (for multiple files)
        $index = $request->get('index');
        
        if ($index !== null && $product->pdfs_count > 0) {
            // Download specific PDF by index
            $pdfFiles = $product->pdf_files_array;
            if (isset($pdfFiles[$index])) {
                $filePath = $pdfFiles[$index];
                $fileName = basename($filePath);
            }
        } elseif ($product->pdfs_count > 0) {
            // Download first PDF if multiple available
            $pdfFiles = $product->pdf_files_array;
            if (!empty($pdfFiles)) {
                $filePath = $pdfFiles[0];
                $fileName = basename($filePath);
            }
        }
        
        if (!$filePath || !Storage::disk('uploads')->exists($filePath)) {
            abort(404, 'File not found.');
        }
        
        // Increment download count
        $product->increment('download_count');
        
        $fullPath = Storage::disk('uploads')->path($filePath);
        return response()->download($fullPath, $fileName);
    }

    /**
     * Branded PDF preview page — logo on top, PDF pages rendered below.
     */
    public function previewPdfPage(string $class, string $subject, string $slug, ?int $index = 0)
    {
        $product = EstoreProduct::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $expectedClass = Str::slug($product->class ?? 'all');
        $expectedSubject = Str::slug($product->subject ?? 'all');

        if ($expectedClass !== $class || $expectedSubject !== $subject) {
            return redirect()->to(
                route('estore.preview.page', array_merge(estore_route_params($product), ['index' => $index ?? 0])),
                301
            );
        }

        $this->ensureProductFileAccess($product);

        $index = (int) ($index ?? 0);
        $pdfFiles = $product->pdf_files_array;

        if (empty($pdfFiles) || !isset($pdfFiles[$index])) {
            abort(404, 'PDF not found.');
        }

        $filePath = $pdfFiles[$index];
        if (!Storage::disk('uploads')->exists($filePath)) {
            abort(404, 'File not found.');
        }

        return view('frontend.estore.pdf-preview', [
            'product' => $product,
            'index' => $index,
            'fileName' => basename($filePath),
            'pdfStreamUrl' => route('estore.preview.pdf', ['product' => $product->id, 'index' => $index]),
            'backUrl' => estore_show_url($product),
        ]);
    }

    /**
     * Preview PDF file inline in the browser (same access rules as download)
     */
    public function previewPdf(Request $request, EstoreProduct $product)
    {
        $this->ensureProductFileAccess($product);

        $index = $request->get('index');
        $filePath = null;
        $fileName = null;

        if ($product->pdfs_count > 0) {
            $pdfFiles = $product->pdf_files_array;
            if ($index !== null && isset($pdfFiles[$index])) {
                $filePath = $pdfFiles[$index];
            } elseif (!empty($pdfFiles)) {
                $filePath = $pdfFiles[0];
            }
            $fileName = $filePath ? basename($filePath) : null;
        }

        if (!$filePath || !Storage::disk('uploads')->exists($filePath)) {
            abort(404, 'File not found.');
        }

        $fullPath = Storage::disk('uploads')->path($filePath);

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    /**
     * Download Excel file (Supports both single and multiple)
     */
    public function downloadExcel(Request $request, EstoreProduct $product)
    {
        // Check purchase for paid products
        if ($product->pricing_type == 'paid') {
            $hasPurchased = false;
            
            if (Auth::check()) {
                $hasPurchased = EstorePayment::where('user_id', Auth::id())
                    ->where('product_id', $product->id)
                    ->where('status', 'success')
                    ->exists();
            } else {
                $purchasedProducts = session()->get('purchased_products', []);
                $hasPurchased = in_array($product->id, $purchasedProducts);
            }
            
            if (!$hasPurchased) {
                abort(403, 'You need to purchase this product to download.');
            }
        }
        
        $filePath = null;
        $fileName = null;
        
        // Check if specific index is requested (for multiple files)
        $index = $request->get('index');
        
        if ($index !== null && $product->excels_count > 0) {
            // Download specific Excel by index
            $excelFiles = $product->excel_files_array;
            if (isset($excelFiles[$index])) {
                $filePath = $excelFiles[$index];
                $fileName = basename($filePath);
            }
        } elseif ($product->excels_count > 0) {
            // Download first Excel if multiple available
            $excelFiles = $product->excel_files_array;
            if (!empty($excelFiles)) {
                $filePath = $excelFiles[0];
                $fileName = basename($filePath);
            }
        }
        
        if (!$filePath || !Storage::disk('uploads')->exists($filePath)) {
            abort(404, 'File not found.');
        }
        
        // Increment download count
        $product->increment('download_count');
        
        $fullPath = Storage::disk('uploads')->path($filePath);
        return response()->download($fullPath, $fileName);
    }

    private function ensureProductFileAccess(EstoreProduct $product): void
    {
        if ($product->pricing_type != 'paid') {
            return;
        }

        $hasPurchased = false;

        if (Auth::check()) {
            $hasPurchased = EstorePayment::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->where('status', 'success')
                ->exists();
        } else {
            $purchasedProducts = session()->get('purchased_products', []);
            $hasPurchased = in_array($product->id, $purchasedProducts);
        }

        if (!$hasPurchased) {
            abort(403, 'You need to purchase this product to preview.');
        }
    }
}