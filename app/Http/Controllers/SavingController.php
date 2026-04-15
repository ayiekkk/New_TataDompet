<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use App\Models\SavingHistory;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingController extends Controller
{
    // ========================
    // LIST SAVINGS
    // ========================
    public function index()
    {
        $savings = Saving::where('user_id', Auth::id())->get();

        foreach ($savings as $s) {
            $s->progress = $s->target > 0
                ? round(($s->amount / $s->target) * 100, 2)
                : 0;
        }

        return view('savings.index', compact('savings'));
    }

    // ========================
    // CREATE SAVING
    // ========================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'target' => 'required|numeric|min:0'
        ]);

        Saving::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'target' => $request->target,
            'amount' => 0
        ]);

        return back()->with('success', 'Tabungan dibuat');
    }

    // ========================
    // DETAIL + HISTORY
    // ========================
    public function show(Saving $saving)
    {
        if ($saving->user_id !== Auth::id()) {
            abort(403);
        }

        $histories = $saving->histories()->latest()->get();

        return view('savings.show', compact('saving', 'histories'));
    }

    // ========================
    // TAMBAH TABUNGAN (CREATE HISTORY)
    // ========================
    public function add(Request $request, Saving $saving)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        if ($saving->user_id !== Auth::id()) {
            abort(403);
        }

        // hitung saldo
        $balance = Transaction::where('user_id', Auth::id())
            ->selectRaw("
                SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) -
                SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END)
                AS balance
            ")
            ->value('balance') ?? 0;

        if ($request->amount > $balance) {
            return back()->with('error', 'Saldo tidak cukup');
        }

        $remaining = $saving->target - $saving->amount;

        if ($remaining <= 0) {
            return back()->with('error', 'Target sudah tercapai');
        }

        $amountToSave = min($request->amount, $remaining);

        // kategori tabungan
        $category = Category::firstOrCreate([
            'user_id' => Auth::id(),
            'name' => 'Tabungan'
        ]);

        // transaksi keluar
        Transaction::create([
            'user_id' => Auth::id(),
            'type' => 'expense',
            'amount' => $amountToSave,
            'category_id' => $category->id,
            'date' => now(),
        ]);

        // update saving
        $saving->increment('amount', $amountToSave);

        // simpan history
        SavingHistory::create([
            'saving_id' => $saving->id,
            'user_id' => Auth::id(),
            'amount' => $amountToSave,
            'date' => now(),
        ]);

        return back()->with('success', 'Berhasil menabung');
    }

    // ========================
    // EDIT SAVING
    // ========================
    public function update(Request $request, Saving $saving)
    {
        if ($saving->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required',
            'target' => 'required|numeric|min:0'
        ]);

        if ($request->target < $saving->amount) {
            return back()->with('error', 'Target tidak boleh lebih kecil dari saldo');
        }

        $saving->update([
            'name' => $request->name,
            'target' => $request->target
        ]);

        return back()->with('success', 'Tabungan diupdate');
    }

    // ========================
    // DELETE SAVING
    // ========================
    public function destroy(Saving $saving)
    {
        if ($saving->user_id !== Auth::id()) {
            abort(403);
        }

        $saving->delete();

        return back()->with('success', 'Tabungan dihapus');
    }

    // ========================
    // EDIT HISTORY
    // ========================
    public function updateHistory(Request $request, $id)
    {
        $history = SavingHistory::find($id);

        if (!$history) {
            return back()->with('error', 'History tidak ditemukan');
        }

        if ($history->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $saving = $history->saving;

        if (!$saving) {
            return back()->with('error', 'Saving tidak ditemukan');
        }

        // update history
        $history->update([
            'amount' => $request->amount
        ]);

        // 🔥 HITUNG ULANG TOTAL
        $total = $saving->histories()->sum('amount');

        // 🔥 VALIDASI TARGET
        if ($total > $saving->target) {
            return back()->with('error', 'Melebihi target');
        }

        // update saving
        $saving->update([
            'amount' => $total
        ]);

        return back()->with('success', 'Histori diupdate');
    }

    // ========================
    // DELETE HISTORY
    // ========================
    public function deleteHistory($id)
    {
        $history = SavingHistory::find($id);

        if (!$history) {
            return back()->with('error', 'History tidak ditemukan');
        }

        if ($history->user_id !== Auth::id()) {
            abort(403);
        }

        $saving = $history->saving;

        if (!$saving) {
            return back()->with('error', 'Saving tidak ditemukan');
        }

        // hapus history dulu
        $history->delete();

        // 🔥 HITUNG ULANG
        $total = $saving->histories()->sum('amount');

        // update saving
        $saving->update([
            'amount' => $total
        ]);

        return back()->with('success', 'Histori dihapus');
    }
}
