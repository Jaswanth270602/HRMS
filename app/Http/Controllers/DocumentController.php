<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::where('user_id', auth()->id())
            ->orderBy('upload_date', 'desc')
            ->get();
        
        return view('documents.index', compact('documents'));
    }

    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'document_type' => 'required|in:pf_number,uan,pan,aadhaar,tenth,inter,degree,offer_letter,other',
            'document_name' => 'required|string|max:255',
            'file' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('documents/' . auth()->id(), $filename, 'public');

        Document::create([
            'user_id' => auth()->id(),
            'document_type' => $request->document_type,
            'document_name' => $request->document_name,
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'upload_date' => now(),
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Document uploaded successfully!');
    }

    public function download(Document $document)
    {
        // Check authorization
        if (!auth()->user()->isAdmin() && $document->user_id !== auth()->id()) {
            abort(403);
        }

        return Storage::disk('public')->download($document->file_path);
    }

    public function destroy(Document $document)
    {
        // Check authorization
        if (!auth()->user()->isAdmin() && $document->user_id !== auth()->id()) {
            abort(403);
        }

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted successfully!');
    }

    public function all()
    {
        $documents = Document::with('user')
            ->orderBy('upload_date', 'desc')
            ->paginate(20);
        
        return view('documents.all', compact('documents'));
    }
}
