@extends('layouts.app')

@section('title', 'Upload de PDF')

@section('content')
    <h1 class="h3 mb-4">Upload de PDF</h1>

    <div class="bg-white p-4 rounded shadow-sm" style="max-width: 640px;">
        <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
            @csrf

            <div id="dropzone"
                 class="border border-2 border-dashed rounded p-5 text-center"
                 style="cursor: pointer; background-color: #f8f9fa;">
                <p class="mb-1 fs-5">📄 Arraste um ou mais PDFs aqui</p>
                <p class="text-muted mb-0">ou clique para selecionar</p>
                <input type="file" name="pdfs[]" id="pdfInput" accept="application/pdf" multiple class="d-none">
            </div>

            <div id="fileList" class="mt-3"></div>

            <button type="submit" class="btn btn-success mt-3" id="submitBtn" disabled>Importar</button>
        </form>
    </div>

    <script>
        const dropzone = document.getElementById('dropzone');
        const input = document.getElementById('pdfInput');
        const fileList = document.getElementById('fileList');
        const submitBtn = document.getElementById('submitBtn');

        dropzone.addEventListener('click', () => input.click());

        ['dragenter', 'dragover'].forEach(evt => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.add('border-success');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-success');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            input.files = e.dataTransfer.files;
            updateFileList();
        });

        input.addEventListener('change', updateFileList);

        function updateFileList() {
            fileList.innerHTML = '';
            submitBtn.disabled = input.files.length === 0;

            Array.from(input.files).forEach(file => {
                const p = document.createElement('p');
                p.className = 'mb-1 text-muted small';
                p.textContent = '📎 ' + file.name;
                fileList.appendChild(p);
            });
        }
    </script>
@endsection
