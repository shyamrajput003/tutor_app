<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserLead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class UserLeadController extends Controller
{
    public function index(Request $request)
    {
        $query = UserLead::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }
        
        if ($request->filled('phone')) {
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }
        
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $leads = $query->latest()->paginate(15)->withQueryString();
        
        return view('admin.leads.index', compact('leads'));
    }

    public function show($id)
    {
        $lead = UserLead::findOrFail($id);
        return view('admin.leads.show', compact('lead'));
    }

    public function destroy($id)
    {
        try {
            $lead = UserLead::findOrFail($id);
            $lead->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Lead deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete lead.'
            ], 500);
        }
    }

    public function export(Request $request)
    {
        $query = UserLead::query();

        // Apply same filters as index
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }
        
        if ($request->filled('phone')) {
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }
        
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $leads = $query->latest()->get();

        // Create CSV file
        $filename = 'user-leads-' . date('Y-m-d-His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($leads) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'ID', 
                'Name', 
                'Email', 
                'Phone', 
                'User Type', 
                'City', 
                'Subject', 
                'Message', 
                'IP Address', 
                'Subscribed', 
                'Created At', 
                'Updated At'
            ]);
            
            // Add data rows
            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id,
                    $lead->name,
                    $lead->email,
                    $lead->phone,
                    $lead->user_type,
                    $lead->city ?? '',
                    $lead->subject ?? '',
                    $lead->message ?? '',
                    $lead->ip_address ?? '',
                    $lead->is_subscribed ? 'Yes' : 'No',
                    $lead->created_at,
                    $lead->updated_at
                ]);
            }
            
            fclose($file);
        };
        
        return Response::stream($callback, 200, $headers);
    }
}