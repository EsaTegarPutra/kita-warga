<?php

namespace App\Http\Controllers;

use App\Models\CashTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CashTransactionController extends Controller
{
    public function listCashTransaction()
    {
        $cashTransactions = CashTransaction::orderBy('created_at', 'desc')->get();

        $totalIncome = CashTransaction::where('type', 'income')->sum('amount');
        $totalExpense = CashTransaction::where('type', 'expense')->sum('amount');
        $totalBalance = $totalIncome - $totalExpense;

        return view('admin.data.cash-transaction', compact(
            'cashTransactions',
            'totalIncome',
            'totalExpense',
            'totalBalance'
        ));
    }

    public function storeCashTransaction(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required',
            'amount' => 'required',
            'transaction_date' => 'required',
            'description' => 'required',
            'attachment' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // dd($request->all());

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')
                ->store('cash_transaction', 'public');
        }

        $validated['created_by'] = Auth::id();

        CashTransaction::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Data Kas berhasil ditambahkan');
    }

    public function updateCashTransaction(Request $request, $id)
    {
        $cash_transaction = CashTransaction::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required',
            'amount' => 'required',
            'transaction_date' => 'required',
            'description' => 'required',
            'attachment' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            if ($cash_transaction->attachment) {
                Storage::disk('public')->delete($cash_transaction->attachment);
            }

            $validated['attachment'] = $request->file('attachment')
                ->store('cash_transaction', 'public');
        }

        $validated['updated_by'] = Auth::id();

        $cash_transaction->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Data Kas berhasil diperbarui');
    }

    public function destroyCashTransaction($id)
    {
        $cash_transaction = CashTransaction::findOrFail($id);

        if ($cash_transaction->attachment) {
            Storage::disk('public')->delete($cash_transaction->attachment);
        }

        $cash_transaction->delete();

        return redirect()
            ->back()
            ->with('success', 'Data Kas berhasil dihapus');
    }
}
