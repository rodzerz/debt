<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Debt;
use Carbon\Carbon;

class DebtController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Debt::class, 'debt');
    }

    public function create()
    {
        return view('debts.create');
    }

    public function index()
    {
        $debts = auth()->user()->debts()->get();

        
        foreach ($debts as $debt) {
            $debt->is_due_soon = false;

            if ($debt->datums_lidz) {
                $daysLeft = Carbon::parse($debt->datums_lidz)->diffInDays(Carbon::now(), false);

                if ($daysLeft >= 0 && $daysLeft <= 3) {
                    $debt->is_due_soon = true;
                }
            }
        }

        return view('debts.index', compact('debts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vards' => 'required|string|max:255',
            'summa' => 'required|numeric|min:0',
            'valuta' => 'required|string|max:10',
            'datums_lidz' => 'nullable|date',
            'apraksts' => 'nullable|string'
        ]);

        $data['user_id'] = auth()->id();

        Debt::firstOrCreate([
            'user_id' => $data['user_id'],
            'vards' => $data['vards'],
            'summa' => $data['summa'],
            'valuta' => $data['valuta'],
            'datums_lidz' => $data['datums_lidz'],
            'apraksts' => $data['apraksts'],
        ]);

        return redirect()->route('debts.index')->with('success', 'Parāds pievienots!');
    }

    public function show(Debt $debt)
    {
        $debt->is_due_soon = false;

        if ($debt->datums_lidz) {
            $daysLeft = Carbon::parse($debt->datums_lidz)->diffInDays(Carbon::now(), false);

            if ($daysLeft >= 0 && $daysLeft <= 3) {
                $debt->is_due_soon = true;
            }
        }

        return view('debts.show', compact('debt'));
    }

    public function edit(Debt $debt)
    {
        return view('debts.edit', compact('debt'));
    }

    public function update(Request $request, Debt $debt)
    {
        $data = $request->validate([
            'vards' => 'required|string|max:255',
            'summa' => 'required|numeric|min:0',
            'valuta' => 'required|string|max:10',
            'datums_lidz' => 'nullable|date',
            'apraksts' => 'nullable|string'
        ]);

        $debt->update($data);

        return redirect()->route('debts.index')->with('success', 'Parāds atjaunināts!');
    }

    public function destroy(Debt $debt)
    {
        $debt->delete();

        return redirect()->route('debts.index')->with('success', 'Parāds izdzēsts!');
    }
}
