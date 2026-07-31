@extends('layouts.app')

@section('title', 'Descarte de Máquinas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="h3 mb-0">Descarte de Máquinas</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('disposal.report') }}" class="btn btn-outline-dark">📄 Gerar Relatório</a>
            <a href="{{ route('disposal.create') }}" class="btn btn-success">+ Nova Máquina</a>
        </div>
    </div>

    @if ($machines->isEmpty())
        <div class="alert alert-info">Nenhuma máquina cadastrada para descarte ainda.</div>
    @else
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-striped table-bordered mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Ordem</th>
                        <th>Máquina</th>
                        <th>Motivo</th>
                        <th>Data do Descarte</th>
                        <th>Cadastrado por</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($machines as $machine)
                        <tr>
                            <td><span class="badge bg-dark">{{ $machine->order_number }}</span></td>
                            <td>{{ $machine->name }}</td>
                            <td>{{ $machine->reason ?? '-' }}</td>
                            <td>{{ optional($machine->disposal_date)->format('d/m/Y') }}</td>
                            <td class="text-muted small">{{ optional($machine->creator)->name ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
