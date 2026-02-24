
@extends('layouts.app')

@section('títol', 'Canviar nom de la llista')

@section('content')
<style>
    h1, h2, h3, h4, h5 {
    color: var(--text-color);
    text-shadow: none;
}

body, p, label, span, div {
    color: var(--text-color);
    .form-control, input, textarea, select {
        background: var(--select-bg);
        border: 1px solid var(--muted-border);
        color: var(--text-color);
        padding: 10px 15px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .form-control::placeholder {
        color: rgba(2,2,2,0.45);
    }

    .form-control:focus {
        background: var(--select-bg);
        border-color: var(--btn-bg-primary);
        color: var(--text-color);
        box-shadow: 0 0 0 0.08rem rgba(33,150,245,0.12);
        outline: none;
    }

    .form-label {
        color: var(--text-color);
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 14px;
        margin-right: 18px;
    }

    .mb-3 .form-control { margin-top: 8px; }

    @media (min-width: 769px) {
        .mb-3 { display: flex; align-items: center; gap: 16px; }
        .mb-3 .form-label { margin-bottom: 0; width: 220px; text-align: left; margin-right: 16px; }
        .mb-3 .form-control { margin-top: 0; flex: 1; }
    }

    .btn {
        padding: 10px 18px;
        border-radius: 6px;
        font-size: 14px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        background-color: var(--btn-bg-default);
        color: var(--btn-text-default);
        transition: all 0.2s ease;
        display: inline-block;
        margin-right: 10px;
    }

    .btn:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .btn-outline-primary,
    .btn-primary {
        border-color: var(--grad-primary-1);
        color: var(--grad-primary-1);
        background-color: var(--grad-primary-10);
    }
    .btn-outline-primary:hover,
    .btn-primary:hover {
        background-color: var(--grad-primary-1);
        color: #1a0b2e;
    }

    .btn-outline-secondary,
    .btn-secondary {
        border-color: #60a5fa;
        color: #60a5fa;
        background-color: rgba(96, 165, 250, 0.1);
    }
    .btn-outline-secondary:hover,
    .btn-secondary:hover {
        background-color: #60a5fa;
        color: #0f3460;
    }

    .container {
        max-width: 600px;
        margin: 0 auto;
    }

    h1 {
        font-size: 32px;
        text-align: center;
        margin-bottom: 48px; /* increased spacing between title and input */
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .text-center { display:flex; flex-direction:column; gap:12px; align-items:stretch; }
        .text-center .btn { width:100%; margin:0 !important; padding:12px 14px !important; }
        .text-center .btn-save { background: var(--success) !important; color: #fff !important; border:none !important; }
        .text-center .btn-cancel { background: var(--card-bg) !important; color: var(--danger) !important; border: 1px solid var(--muted-border) !important; }
    }
</style>
<div class="container py-4">
    <h1 class="mb-4">Canviar nom</h1>

    <form action="{{ route('llistes.actualitzar', $llista->id_llista_compra) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nou nom</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $llista->nom) }}" required>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-save">Desar canvis</button>
            <a href="{{ route('llistes.index') }}" class="btn btn-cancel">Cancel·lar</a>
        </div>
    </form>
</div>
@endsection
```// filepath: c:\Users\user\Desktop\PROJECTE ACABAT\projecteDevchallenge2-1\projecteDevchallenge2-1\resources\views\llistes\editarNom.blade.php
@extends('layouts.app')

@section('títol', 'Canviar nom de la llista')

@section('content')
<style>
    h1, h2, h3, h4, h5 {
    color: var(--text-color);
    text-shadow: none;
}

body, p, label, span, div {
    color: var(--text-color);
    .form-control, input, textarea, select {
        background: var(--select-bg);
        border: 1px solid var(--muted-border);
        color: var(--text-color);
        padding: 10px 15px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .form-control::placeholder {
        color: rgba(2,2,2,0.45);
    }

    .form-control:focus {
        background: var(--select-bg);
        border-color: var(--btn-bg-primary);
        color: var(--text-color);
        box-shadow: 0 0 0 0.08rem rgba(33,150,245,0.12);
        outline: none;
    }

    .form-label {
        color: var(--text-color);
        font-weight: 600;
        font-size: 16px;
        margin-bottom: 14px;
        margin-right: 18px;
    }

    .mb-3 .form-control { margin-top: 8px; }

    @media (min-width: 769px) {
        .mb-3 { display: flex; align-items: center; gap: 16px; }
        .mb-3 .form-label { margin-bottom: 0; width: 220px; text-align: left; margin-right: 16px; }
        .mb-3 .form-control { margin-top: 0; flex: 1; }
    }

    .btn {
        padding: 10px 18px;
        border-radius: 6px;
        font-size: 14px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        background-color: var(--btn-bg-default);
        color: var(--btn-text-default);
        transition: all 0.2s ease;
        display: inline-block;
        margin-right: 10px;
    }

    .btn:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .btn-outline-primary,
    .btn-primary {
        border-color: var(--grad-primary-1);
        color: var(--grad-primary-1);
        background-color: var(--grad-primary-10);
    }
    .btn-outline-primary:hover,
    .btn-primary:hover {
        background-color: var(--grad-primary-1);
        color: #1a0b2e;
    }

    .btn-outline-secondary,
    .btn-secondary {
        border-color: #60a5fa;
        color: #60a5fa;
        background-color: rgba(96, 165, 250, 0.1);
    }
    .btn-outline-secondary:hover,
    .btn-secondary:hover {
        background-color: #60a5fa;
        color: #0f3460;
    }

    .container {
        max-width: 600px;
        margin: 0 auto;
    }

    h1 {
        font-size: 32px;
        text-align: center;
        margin-bottom: 48px; /* increased spacing between title and input */
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .text-center { display:flex; flex-direction:column; gap:12px; align-items:stretch; }
        .text-center .btn { width:100%; margin:0 !important; padding:12px 14px !important; }
        .text-center .btn-save { background: var(--success) !important; color: #fff !important; border:none !important; }
        .text-center .btn-cancel { background: var(--card-bg) !important; color: var(--danger) !important; border: 1px solid var(--muted-border) !important; }
    }
</style>
<div class="container py-4">
    <h1 class="mb-4">Canviar nom</h1>

    <form action="{{ route('llistes.actualitzar', $llista->id_llista_compra) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nou nom</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $llista->nom) }}" required>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-save">Desar canvis</button>
            <a href="{{ route('llistes.index') }}" class="btn btn-cancel">Cancel·lar</a>
        </div>
    </form>
</div>
@endsection