@extends('layouts.app')

@section('title', 'Nova Máquina para Descarte')

@section('content')
    <h1 class="h3 mb-4">Cadastrar Máquina para Descarte</h1>

    <div class="bg-white p-4 rounded shadow-sm" style="max-width: 560px;">
        <form action="{{ route('disposal.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nome / Modelo da Máquina</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Descrição</label>
                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="reason" class="form-label">Motivo do Descarte</label>
                <textarea name="reason" id="reason" class="form-control" rows="2">{{ old('reason') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="disposal_date" class="form-label">Data do Descarte</label>
                <input type="date" name="disposal_date" id="disposal_date" class="form-control" value="{{ old('disposal_date') }}" required>
            </div>
            <button type="submit" class="btn btn-success">Cadastrar</button>
        </form>
    </div>
@endsection
