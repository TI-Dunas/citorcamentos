<?php

namespace App\Http\Controllers;

use App\Models\Document;

class DocumentController extends Controller
{
    /**
     * Exibe a página principal com a tabela de orçamentos, ordenada por
     * data de aprovação (mais recentes primeiro).
     */
    public function index()
    {
        $documents = Document::orderBy('document_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('documents.index', compact('documents'));
    }
}
