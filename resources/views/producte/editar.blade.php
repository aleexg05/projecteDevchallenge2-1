@extends('layouts.app')

@section('títol', 'Editar producte')

@section('content')
<style>
    * { color: var(--text-color); }

    .page-title {
        font-size: 36px;
        font-weight: 600;
        margin-bottom: 18px;
        text-align: left;
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--text-color);
    }

    .back-arrow {
        color: var(--grad-primary-1);
        text-decoration: none;
        font-size: 28px;
        font-weight: 300;
        transition: all 0.2s ease;
        padding: 8px;
        margin: -8px;
    }
    .back-arrow:hover { color: var(--btn-text-primary); transform: translateX(-4px); }

    @media (min-width: 769px) {
        .back-arrow {
            font-size: 36px;
            padding: 12px;
            margin: -12px;
        }
    }

    .form-card {
        background: var(--card-bg);
        border: 1px solid var(--muted-border);
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 12px 40px var(--muted-shadow);
        backdrop-filter: none;
        margin-top: 12px;
    }

    .form-control, .form-select, input, textarea, select {
        background: var(--select-bg);
        border: 1px solid rgba(2,2,2,0.08);
        color: var(--text-color);
        padding: 14px 16px;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 16px;
        width: 100%;
        box-sizing: border-box;
    }
    .form-control::placeholder { color: rgba(2,2,2,0.45); }
    .form-label { 
        color: var(--text-color); 
        font-weight: 600; 
        margin-bottom: 10px; 
        font-size: 16px;
        display: block;
        text-align: left;
    }
    .form-control:focus, .form-select:focus { 
        box-shadow: 0 8px 30px rgba(33,150,245,0.12); 
        border-color: var(--btn-bg-primary);
        outline: none;
    }

    .mb-3 {
        margin-bottom: 24px;
    }

    .meta-row { display:flex; gap:8px; align-items:center; margin-top:8px; }
    .badge { padding:6px 12px; border-radius:999px; font-size:14px; background: var(--grad-primary-12); color: var(--grad-primary-1); }

    .btn { border-radius:10px; font-size:16px; }
    .btn-main { border:none; background: var(--btn-bg-primary); color: var(--btn-text-primary); font-weight:700; }
    .btn-main:hover { filter:brightness(0.95); transform: translateY(-2px); }
    .btn-ghost { border:1px solid var(--muted-border); background:transparent; color:var(--text-color); }

    .btn-save {
        border: none;
        background: #3b82f6;
        color: #ffffff;
        font-weight: 600;
        padding: 12px 24px;
    }
    .btn-save:hover {
        background: #2563eb;
        color: #ffffff;
    }
    .btn-cancel {
        border: 1px solid var(--muted-border);
        background: var(--bg-page);
        color: #ef4444;
        padding: 12px 24px;
    }
    .btn-cancel:hover {
        background: rgba(15,23,36,0.03);
        color: #ef4444;
    }

    .buttons-container {
        display: flex;
        flex-direction: row;
        justify-content: center;
        align-items: center;
        gap: 16px;
        margin-top: 24px;
    }

    .buttons-container .btn {
        margin: 0;
    }

    @media (max-width:768px) {
        .container { padding: 0 16px; }
        .page-title { font-size:28px; }
        .form-card { padding:16px; }

        .form-label { display:block; text-align:left; width:100%; }
        .form-control, .form-select { width:100%; display:block; }

        .meta-row { flex-direction: column; align-items: flex-start; gap:8px; margin-top:8px; }
        .badge { margin-right: 0; }

        .buttons-container { flex-direction:column; gap:12px; align-items: center; }
        .buttons-container .btn { width:100%; max-width: 400px; text-align: center; }
    }

    .container { max-width:640px; margin:0 auto; }
</style>

<div class="container" style="padding-top:80px; padding-bottom:40px;">
    <h1 class="page-title">
        <a href="{{ isset($llista) ? route('productes.index', $llista->id_llista_compra) : ( $returnTo ?? route('productes.index') ) }}" class="back-arrow">‹</a>
        <span class="icon-basket product-icon" aria-hidden="true">@include('components.icon-basket')</span>Editar producte
    </h1>
    <!-- Comprovem si ha errors de validació i els mostrem -->

    <div class="form-card">
        @if ($errors->any())
            <div class="alert alert-danger" style="background: rgba(220, 38, 38, 0.18); border: 1px solid rgba(220, 38, 38, 0.45); color: var(--text-color); border-radius: 10px; padding: 14px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('productes.update', [$llista->id_llista_compra, $producte->id_producte]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nom_producte" class="form-label">Nom del producte</label>
                <input type="text" name="nom_producte" id="nom_producte" class="form-control" value="{{ old('nom_producte', $producte->nom_producte) }}" required>
            </div>

            <div class="mb-3">
                <label for="id_categoria" class="form-label">Categoria</label>
                <select name="id_categoria" id="id_categoria" class="form-select" required>
                    @foreach($categories as $categoria)
                        <option value="{{ $categoria->id_categoria }}" @if($producte->id_categoria == $categoria->id_categoria) selected @endif>
                            {{ $categoria->nom_categoria }}
                        </option>
                    @endforeach
                </select>

            </div>

            <div class="mb-3">
                <label for="etiqueta_producte" class="form-label">Etiqueta</label>
                <select name="etiqueta_producte" id="etiqueta_producte" class="form-select">
                    <option value="">Sense etiqueta</option>
                    @foreach($etiquetas as $etiqueta)
                        <option value="{{ $etiqueta->etiqueta_producte }}" @if($producte->etiqueta_producte == $etiqueta->etiqueta_producte) selected @endif>
                            {{ $etiqueta->etiqueta_producte }}
                        </option>
                    @endforeach
                </select>
            </div>



            <div class="buttons-container">
                <button type="submit" class="btn btn-save">Desar canvis</button>
                <a href="{{ route('productes.index', $llista->id_llista_compra) }}" class="btn btn-cancel">Cancel·lar</a>
            </div>
        </form>
    </div>
</div>
@endsection