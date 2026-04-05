<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingController extends Controller
{
    public function index()
    {
        $savings = Saving::where('user_id', Auth::id())->get();

        // hitung progress
        foreach ($savings as $s) {
            $s->progress = $s->target > 0
                ? round(($s->amount / $s->target) * 100, 2)
                : 0;
        }

        return view('savings.index', compact('savings'));
    }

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

        return back();
    }

    public function add(Request $request, Saving $saving)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        // 🔒 cek ownership
        if ($saving->user_id !== Auth::id()) {
            abort(403);
        }

        // 🔥 hitung saldo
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

        // (opsional) batas target
        if ($saving->amount + $request->amount > $saving->target) {
            return back()->with('error', 'Melebihi target tabungan');
        }

        // 🔥 catat sebagai transaksi
        Transaction::create([
            'user_id' => Auth::id(),
            'type' => 'expense',
            'amount' => $request->amount,
            'category_id' => null,
            'date' => now(),
        ]);

        // tambah ke tabungan
        $saving->increment('amount', $request->amount);

        return back()->with('success', 'Berhasil menabung');
    }

    public function destroy(Saving $saving)
    {
        $saving->delete();
        return back();
    }
}
