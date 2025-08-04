<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    protected $supabaseService;

    public function __construct(SupabaseStorageService $supabaseService)
    {
        $this->supabaseService = $supabaseService;
    }

    public function index()
    {
        $query = Document::query();
        
        // Filter by status
        if (request('status')) {
            $query->where('status', request('status'));
        }
        
        // Filter by type
        if (request('type')) {
            $query->where('type', request('type'));
        }
        
        // Filter by date range
        if (request('date_from')) {
            $query->whereDate('created_at', '>=', request('date_from'));
        }
        if (request('date_to')) {
            $query->whereDate('created_at', '<=', request('date_to'));
        }
        
        // Search by name
        if (request('search')) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }
        
        $documents = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Get statistics
        $totalDocuments = Document::count();
        $pendingDocuments = Document::where('status', 'pending')->count();
        $approvedDocuments = Document::where('status', 'approved')->count();
        $isoDocuments = Document::where('type', 'iso')->count();
        
        return view('superadmin.documents.index', compact('documents', 'totalDocuments', 'pendingDocuments', 'approvedDocuments', 'isoDocuments'));
    }

    public function create()
    {
        return view('superadmin.documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:iso,audit,misc',
            'description' => 'nullable|string',
            'file' => 'required|mimes:pdf|max:20480', // 20MB max
        ]);

        try {
            $file = $request->file('file');
            
            // Try to upload to Supabase first
            if ($this->supabaseService->isConfigured()) {
                $fileUrl = $this->supabaseService->uploadDocument($file, 'superadmin', $request->type);
                $filePath = $fileUrl;
            } else {
                // Fallback to local storage
                $filePath = $file->store('documents', 'public');
            }

            Document::create([
                'name' => $request->name,
                'file_path' => $filePath,
                'type' => $request->type,
                'description' => $request->description,
                'status' => 'approved',
                'document_type' => $request->type,
                'uploaded_by' => Auth::id(),
            ]);

            return redirect()->route('documents.index')->with('success', 'Document uploaded successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to upload document: ' . $e->getMessage());
        }
    }

    public function download(Document $document)
    {
        // Check if file is a Supabase URL
        if (filter_var($document->file_path, FILTER_VALIDATE_URL)) {
            // Redirect to Supabase URL for direct download
            return redirect($document->file_path);
        } else {
            // Download from local storage
            return Storage::disk('public')->download($document->file_path, $document->name . '.pdf');
        }
    }

    public function destroy(Document $document)
    {
        try {
            // Delete from Supabase if it's a URL
            if (filter_var($document->file_path, FILTER_VALIDATE_URL)) {
                $this->supabaseService->deleteFile($document->file_path);
            } else {
                // Delete from local storage
                Storage::disk('public')->delete($document->file_path);
            }
            
            $document->delete();
            return redirect()->route('documents.index')->with('success', 'Document deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('documents.index')->with('error', 'Failed to delete document: ' . $e->getMessage());
        }
    }

    /**
     * Approve a document (superadmin only)
     */
    public function approve(Document $document)
    {
        $document->update(['status' => 'approved']);
        return redirect()->route('documents.index')->with('success', 'Document approved successfully.');
    }

    /**
     * Reject a document (superadmin only)
     */
    public function reject(Document $document)
    {
        $document->update(['status' => 'rejected']);
        return redirect()->route('documents.index')->with('success', 'Document rejected successfully.');
    }

    /**
     * Show the form for editing the specified document
     */
    public function edit(Document $document)
    {
        return view('superadmin.documents.edit', compact('document'));
    }

    /**
     * Update the specified document
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:iso,audit,misc',
            'description' => 'nullable|string',
            'file' => 'nullable|mimes:pdf|max:20480', // 20MB max, optional for updates
        ]);

        try {
            $data = [
                'name' => $request->name,
                'type' => $request->type,
                'description' => $request->description,
            ];

            // Handle file upload if a new file is provided
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                
                // Delete old file from Supabase if it's a URL
                if (filter_var($document->file_path, FILTER_VALIDATE_URL)) {
                    $this->supabaseService->deleteFile($document->file_path);
                } else {
                    // Delete from local storage
                    Storage::disk('public')->delete($document->file_path);
                }
                
                // Upload new file
                if ($this->supabaseService->isConfigured()) {
                    $fileUrl = $this->supabaseService->uploadDocument($file, 'superadmin', $request->type);
                    $data['file_path'] = $fileUrl;
                } else {
                    // Fallback to local storage
                    $data['file_path'] = $file->store('documents', 'public');
                }
            }

            $document->update($data);
            return redirect()->route('documents.index')->with('success', 'Document updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update document: ' . $e->getMessage());
        }
    }
}
