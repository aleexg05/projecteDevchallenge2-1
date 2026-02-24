@extends('layouts.app')

@section('títol', 'Afegir producte')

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
        color: var(--btn-bg-primary);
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

    .btn { border-radius:10px; font-size:16px; }
    .btn-main { border:none; background: var(--btn-bg-primary); color: var(--btn-text-primary); font-weight:700; }
    .btn-main:hover { filter:brightness(0.95); transform: translateY(-2px); }
    .btn-ghost { border:1px solid rgba(0,0,0,0.06); background:transparent; color: var(--text-color); }

    .page-title .btn-icon { background: transparent !important; color: #000 !important; display:inline-flex; align-items:center; justify-content:center; margin-right:4px; }
    .page-title .btn-icon svg { stroke: currentColor; fill: none; }

    .buttons-container { display:flex; align-items:center; justify-content:center; gap:12px; }
    /* Make the icon compact so it sits closer to the button text */
    .buttons-container .btn-icon { background: transparent !important; color: #000 !important; display:inline-flex; align-items:center; justify-content:center; font-weight:700; margin-right:6px; padding:0 6px; width:auto; height:auto; line-height:1; }
    .buttons-container .btn-save .btn-icon { color: var(--btn-text-primary) !important; background: transparent !important; margin-right:6px; padding:0 6px; }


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

        .buttons-container { flex-direction:column; gap:12px; align-items: center; }
        .buttons-container .btn { width:100%; max-width: 400px; text-align: center; }
    }

    .container { max-width:640px; margin:0 auto; }
</style>

<div class="container" style="padding-top:80px; padding-bottom:40px;">
    <h1 class="page-title">
        <a href="{{ isset($llista) ? route('productes.index', $llista->id_llista_compra) : ( $returnTo ?? route('productes.index') ) }}" class="back-arrow">‹</a>
        <span class="btn-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M12 5v14"/><path d="M5 12h14"/></svg></span> Afegir producte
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

        <form action="{{ route('productes.store', $llista->id_llista_compra) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nom_producte" class="form-label">Nom del producte</label>
                <input type="text" name="nom_producte" id="nom_producte" class="form-control" value="{{ old('nom_producte') }}" required>
            </div>

            <div class="mb-3">
                <label for="id_categoria" class="form-label">Categoria</label>
                <select name="id_categoria" id="id_categoria" class="form-select" required>
                    @foreach($categories as $categoria)
                        <option value="{{ $categoria->id_categoria }}">{{ $categoria->nom_categoria }}</option>
                    @endforeach
                </select>

            </div>

            <div class="mb-3">
                <label for="etiqueta_producte" class="form-label">Etiqueta</label>
                <select name="etiqueta_producte" id="etiqueta_producte" class="form-select">
                    <option value="">Sense etiqueta</option>
                    @foreach($etiquetas as $etiqueta)
                        <option value="{{ $etiqueta->etiqueta_producte }}">{{ $etiqueta->etiqueta_producte }}</option>
                    @endforeach
                </select>
            </div>

            <input type="hidden" name="id_llista_compra" value="{{ $llista->id_llista_compra }}">


            <div class="buttons-container">
                <button type="submit" class="btn btn-save"><span class="btn-icon" aria-hidden="true">+</span> Afegir producte</button>
                <a href="{{ route('productes.index', $llista->id_llista_compra) }}" class="btn btn-cancel">Cancel·lar</a>
            </div>
        </form>
    </div>
</div>
@endsection