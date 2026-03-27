<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Enquiry::query()->orderBy('created_at', 'desc');
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('inquiry_type') && $request->inquiry_type) {
            $query->where('inquiry_type', $request->inquiry_type);
        }
        
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('package', 'like', '%' . $request->search . '%');
            });
        }
        
        $enquiries = $query->paginate(15);
        $statusCounts = [
            'pending' => Enquiry::where('status', 'pending')->count(),
            'contacted' => Enquiry::where('status', 'contacted')->count(),
            'quoted' => Enquiry::where('status', 'quoted')->count(),
            'booked' => Enquiry::where('status', 'booked')->count(),
            'lost' => Enquiry::where('status', 'lost')->count(),
            'total' => Enquiry::count(),
        ];
        
        return view('admin.enquiries.index', compact('enquiries', 'statusCounts', 'request'));
    }

    public function export(Request $request)
    {
        $enquiries = Enquiry::orderBy('created_at', 'desc')->get();
        
        $headers = ['Name', 'Email', 'Phone', 'Country', 'Package', 'Travelers', 'Arrival Date', 'Duration', 'Status', 'Created At'];
        
        $csvData = [];
        foreach ($enquiries as $enquiry) {
            $csvData[] = [
                $enquiry->name,
                $enquiry->email,
                $enquiry->phone,
                $enquiry->country ?? '',
                $enquiry->package ?? '',
                $enquiry->travelers ?? '',
                $enquiry->arrival_date ? $enquiry->arrival_date->format('Y-m-d') : '',
                $enquiry->duration ?? '',
                $enquiry->status,
                $enquiry->created_at->format('Y-m-d H:i:s'),
            ];
        }
        
        $callback = function() use ($headers, $csvData) {
            $output = fopen('php://output', 'w');
            fputcsv($output, $headers);
            foreach ($csvData as $row) {
                fputcsv($output, $row);
            }
            fclose($output);
        };
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="enquiries-' . date('Y-m-d') . '.csv"',
        ]);
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,contacted,quoted,booked,lost',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $enquiry->status;
        $newStatus = $validated['status'];

        $updateData = [
            'status' => $newStatus,
            'notes' => $validated['notes'] ?? null,
        ];

        if ($oldStatus === 'pending' && $newStatus === 'contacted' && !$enquiry->first_contact_at) {
            $updateData['first_contact_at'] = now();
        }

        if ($newStatus === 'booked' && !$enquiry->converted_at) {
            $updateData['converted_at'] = now();
        }

        $enquiry->update($updateData);

        $message = match($newStatus) {
            'contacted' => 'Enquiry marked as contacted.',
            'quoted' => 'Enquiry marked as quoted.',
            'booked' => 'Congratulations! This enquiry has been converted to a booking.',
            'lost' => 'Enquiry marked as lost.',
            default => 'Enquiry updated successfully.',
        };

        return redirect()->back()->with('success', $message);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'country' => 'nullable|string|max:100',
            'package' => 'nullable|string|max:255',
            'travelers' => 'nullable|integer|min:1',
            'arrival_date' => 'nullable|date',
            'duration' => 'nullable|integer|min:1',
            'message' => 'nullable|string',
            'status' => 'nullable|in:pending,contacted,quoted,booked,lost',
        ]);

        Enquiry::create([
            ...$validated,
            'status' => $validated['status'] ?? 'pending',
        ]);

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry created successfully.');
    }

    public function edit(Enquiry $enquiry)
    {
        return view('admin.enquiries.edit', compact('enquiry'));
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();
        
        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted successfully');
    }
}
