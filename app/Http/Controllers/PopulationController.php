<?php

namespace App\Http\Controllers;

use App\Models\FamilyCard;
use App\Models\Population;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PopulationController extends Controller
{
    public function listPopulation()
    {
        $populations = Population::with('familyCard')->orderBy('created_at', 'desc')->get();
        $kkNumbers = FamilyCard::orderBy('created_at', 'desc')->get()->pluck('kk_number');
        return view('admin.data.population', compact('populations', 'kkNumbers'));
    }

    public function storePopulation(Request $request)
    {
        // Hitung usia
        $age = Carbon::parse($request->birth_date)->age;

        $rules = [
            'kk_number' => 'required|string|max:50',
            'name' => 'required|string',
            'birth_place' => 'required|string',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'blood_type' => 'nullable',
            'religion' => 'required',
            'education_level' => 'required',
            'is_employed' => 'required',
            'occupation' => 'required',
            'nationality' => 'required',
            'marital_status' => 'required',
            'family_role' => 'required|string',
            'address' => 'required|string',
            'rt' => 'required',
            'rw' => 'required',
            'village' => 'required',
            'district' => 'required',
            'province' => 'required',
            'postalcode' => 'required',
        ];

        // Jika umur >= 17 tahun → wajib NIK & KTP
        if ($age >= 17) {
            $rules['nik'] = 'required|digits:16|unique:populations,nik';
            $rules['ktp_attachment'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
        } else {
            // Anak-anak → tidak wajib
            $rules['nik'] = 'nullable|digits:16';
            $rules['ktp_attachment'] = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validated = $request->validate($rules);

        // dd($request->all());

        if ($request->hasFile('ktp_attachment')) {
            $validated['ktp_attachment'] = $request->file('ktp_attachment')
                ->store('population', 'public');
        }

        $validated['created_by'] = Auth::id();

        Population::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Data warga berhasil ditambahkan');
    }

    public function updatePopulation(Request $request, $id)
    {
        $population = Population::findOrFail($id);

        // Hitung usia
        $age = Carbon::parse($request->birth_date)->age;

        $rules = [
            'kk_number' => 'required|string|max:50',
            'name' => 'required|string',
            'birth_place' => 'required|string',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'blood_type' => 'nullable',
            'religion' => 'required',
            'education_level' => 'required',
            'is_employed' => 'required',
            'occupation' => 'required',
            'nationality' => 'required',
            'marital_status' => 'required',
            'family_role' => 'required|string',
            'address' => 'required|string',
            'rt' => 'required',
            'rw' => 'required',
            'village' => 'required',
            'district' => 'required',
            'province' => 'required',
            'postalcode' => 'required',
        ];

        // Validasi berdasarkan usia
        if ($age >= 17) {
            $rules['nik'] = 'required|digits:16|unique:populations,nik,' . $population->id;
            $rules['ktp_attachment'] = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
        } else {
            $rules['nik'] = 'nullable|digits:16';
            $rules['ktp_attachment'] = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validated = $request->validate($rules);

        // Handle upload KTP
        if ($request->hasFile('ktp_attachment')) {
            if ($population->ktp_attachment) {
                Storage::disk('public')->delete($population->ktp_attachment);
            }

            $validated['ktp_attachment'] = $request->file('ktp_attachment')
                ->store('population', 'public');
        }

        $validated['updated_by'] = Auth::id();

        $population->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Data warga berhasil diperbarui');
    }

    public function destroyPopulation($id)
    {
        $population = Population::findOrFail($id);

        Storage::disk('public')->delete([
            $population->ktp_attachment
        ]);

        $population->delete();

        return back()->with('success', 'Data warga berhasil dihapus');
    }
}
