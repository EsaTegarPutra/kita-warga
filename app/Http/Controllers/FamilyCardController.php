<?php

namespace App\Http\Controllers;

use App\Models\FamilyCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FamilyCardController extends Controller
{
    public function listFamilyCard()
    {
        $families = FamilyCard::orderBy('created_at', 'desc')->get();

        return view('admin.data.family-card', compact('families'));
    }

    public function storeFamilyCard(Request $request)
    {
        $validated = $request->validate([
            'kk_number' => 'required|string|max:50',
            'head_of_family' => 'required|string|max:255',
            'address' => 'nullable|string',
            'rt' => 'nullable',
            'rw' => 'nullable',
            'village' => 'nullable',
            'district' => 'nullable',
            'province' => 'nullable',
            'postalcode' => 'nullable',
            'issued_date' => 'nullable',
            'kk_attachment' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // dd($request->all());

        if ($request->hasFile('kk_attachment')) {
            $validated['kk_attachment'] = $request->file('kk_attachment')
                ->store('family_card', 'public');
        }

        $validated['created_by'] = Auth::id();

        FamilyCard::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Keluarga berhasil ditambahkan');
    }

    public function updateFamilyCard(Request $request, $id)
    {
        $family_card = FamilyCard::findOrFail($id);

        $validated = $request->validate([
            'kk_number' => 'required|string|max:50',
            'head_of_family' => 'required|string|max:255',
            'address' => 'nullable|string',
            'rt' => 'nullable',
            'rw' => 'nullable',
            'village' => 'nullable',
            'district' => 'nullable',
            'province' => 'nullable',
            'postalcode' => 'nullable',
            'issued_date' => 'nullable',
            'kk_attachment' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('kk_attachment')) {
            if ($family_card->kk_attachment) {
                Storage::disk('public')->delete($family_card->kk_attachment);
            }

            $validated['kk_attachment'] = $request->file('kk_attachment')
                ->store('family_card', 'public');
        }

        $validated['updated_by'] = Auth::id();

        $family_card->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Keluarga berhasil diperbarui');
    }

    public function destroyFamilyCard($id)
    {
        $family_card = FamilyCard::findOrFail($id);

        if ($family_card->kk_attachment) {
            Storage::disk('public')->delete($family_card->kk_attachment);
        }

        $family_card->delete();

        return redirect()
            ->back()
            ->with('success', 'Keluarga berhasil dihapus');
    }
}
