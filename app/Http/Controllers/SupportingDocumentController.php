<?php

namespace App\Http\Controllers;

use App\Models\SupportingDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SupportingDocumentController extends Controller
{
    public function listSupportingDocument()
    {
        $supporting_documents = SupportingDocument::orderBy('created_at', 'desc')->get();

        return view('admin.data.supporting-document', compact('supporting_documents'));
    }

    public function storeSupportingDocument(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'attachment' => 'nullable|mimes:pdf|max:2048',
        ]);

        // dd($request->all());

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')
                ->store('supporting_documents', 'public');
        }

        $validated['created_by'] = Auth::id();

        SupportingDocument::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Dokumen Pendukung berhasil ditambahkan');
    }

    public function updateSupportingDocument(Request $request, $id)
    {
        $supporting_documents = SupportingDocument::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'attachment' => 'nullable|image|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            if ($supporting_documents->attachment) {
                Storage::disk('public')->delete($supporting_documents->attachment);
            }

            $validated['attachment'] = $request->file('attachment')
                ->store('supporting_documents', 'public');
        }

        $validated['updated_by'] = Auth::id();

        $supporting_documents->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Dokumen Pendukung berhasil diperbarui');
    }

    public function destroySupportingDocument($id)
    {
        $supporting_documents = SupportingDocument::findOrFail($id);

        if ($supporting_documents->attachment) {
            Storage::disk('public')->delete($supporting_documents->attachment);
        }

        $supporting_documents->delete();

        return redirect()
            ->back()
            ->with('success', 'Dokumen Pendukung berhasil dihapus');
    }
}
