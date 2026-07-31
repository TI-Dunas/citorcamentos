<?php

namespace App\Http\Controllers;

use App\Models\DisposalMachine;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisposalController extends Controller
{
    public function index()
    {
        $machines = DisposalMachine::orderBy('disposal_date', 'desc')->get();

        return view('disposal.index', compact('machines'));
    }

    public function create()
    {
        return view('disposal.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'reason' => ['nullable', 'string'],
            'disposal_date' => ['required', 'date'],
        ]);

        $nextNumber = (int) DisposalMachine::max('id') + 1;
        $data['order_number'] = 'DESC-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        $data['created_by'] = Auth::id();

        DisposalMachine::create($data);

        return redirect()
            ->route('disposal.index')
            ->with('status', "Máquina cadastrada para descarte com sucesso (ordem {$data['order_number']}).");
    }

    /**
     * Gera um relatório em PDF com todos os cadastros de descarte.
     */
    public function report()
    {
        $machines = DisposalMachine::orderBy('disposal_date')->get();

        $pdf = Pdf::loadView('disposal.report', compact('machines'));

        return $pdf->download('relatorio-descarte-' . now()->format('Y-m-d') . '.pdf');
    }
}
