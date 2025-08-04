<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    public function index()
    {
        $incomes = Transaction::where('user_id', Auth::id())
                              ->where('type', 'income')
                              ->latest()->get();
        return view('incomes.index', compact('incomes'));
    }

    public function create()
    {
        return view('incomes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
            'receipt' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('receipt')) {
            $data['receipt'] = $request->file('receipt')->store('receipts', 'public');
        }

        $data['type'] = 'income';
        $data['user_id'] = Auth::id();

        Transaction::create($data);

        return redirect()->route('incomes.index')->with('success', 'Pemasukan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $income = Transaction::where('id', $id)->where('type', 'income')->where('user_id', Auth::id())->firstOrFail();
        return view('incomes.edit', compact('income'));
    }

    public function update(Request $request, $id)
    {
        $income = Transaction::where('id', $id)->where('type', 'income')->where('user_id', Auth::id())->firstOrFail();

        $data = $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
            'receipt' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('receipt')) {
            if ($income->receipt) {
                Storage::disk('public')->delete($income->receipt);
            }
            $data['receipt'] = $request->file('receipt')->store('receipts', 'public');
        }

        $income->update($data);

        return redirect()->route('incomes.index')->with('success', 'Data pemasukan diperbarui');
    }

    public function destroy($id)
    {
        $income = Transaction::where('id', $id)->where('type', 'income')->where('user_id', Auth::id())->firstOrFail();

        if ($income->receipt) {
            Storage::disk('public')->delete($income->receipt);
        }

        $income->delete();

        return redirect()->route('incomes.index')->with('success', 'Data pemasukan dihapus');
    }
}
