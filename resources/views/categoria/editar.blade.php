@extends('layouts.app')

@section('títol', 'Editar categoria')

@section('content')
<style>
    /
    * {
        color: var(--text-color);
    }


    h1, h2, h3, h4, h5 {
        color: var(--text-color);
        text-shadow: none;
    }


    body, p, label, span, div {
        color: var(--text-color);
    }

    .form-control, input, textarea, select {
        background: var(--select-bg);
        border: 1px solid rgba(2,2,2,0.08);
        color: var(--text-color);
        padding: 14px 16px;
        border-radius: 10px;
        transition: all 0.2s ease;
        font-size: 16px;
        width: 100%;
        box-sizing: border-box;
    }

    .form-control::placeholder {
        color: rgba(2,2,2,0.45);
    }

    .form-control:focus {
        background: var(--select-bg);
        border-color: var(--btn-bg-primary);
        color: var(--text-color);
        box-shadow: 0 8px 30px rgba(33,150,245,0.12);
        outline: none;
    }

    .form-label {
        color: var(--text-color);
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 16px;
        display: block;
        text-align: left;
    }

    .mb-3 {
        margin-bottom: 24px;
    }

    .btn {
        border-radius: 10px;
        font-size: 16px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        background: var(--btn-bg-default);
        color: var(--btn-text-default);
        transition: all 0.2s ease;
        display: inline-block;
        margin-right: 10px;
    }

    .btn:hover {
        background-color: rgba(0,0,0,0.04);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
    }

    .btn-outline-primary {
        border: none;
        background: linear-gradient(135deg, var(--grad-primary-1), var(--grad-primary-2));
        color: #1a0b2e;
        font-weight: 600;
    }
    .btn-outline-primary:hover {
        background: linear-gradient(135deg, var(--grad-alt-1), var(--grad-alt-2));
        color: var(--btn-text-primary);
    }

    .btn-outline-secondary {
        border-color: var(--muted-border);
        color: var(--btn-text-default);
        background: var(--btn-bg-default);
    }
    .btn-outline-secondary:hover {
        background-color: rgba(0,0,0,0.04);
        color: var(--btn-text-default);
    }

    .container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .form-card {
        background: var(--card-bg);
        border: 1px solid var(--muted-border);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 8px 32px var(--muted-shadow);
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 30px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: var(--text-color);
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 32px;
            margin-bottom: 24px;
        }

        .form-card {
            padding: 24px 20px;
        }

        .btn {
            width: 100%;
            margin-right: 0;
            margin-bottom: 12px;
            font-size: 17px;
        }

        .form-control, input {
            padding: 14px 16px;
            font-size: 17px;
        }

        .form-label {
            font-size: 17px;
        }

        .buttons-container {
            flex-direction: column;
            gap: 12px;
        }
        .buttons-container .btn {
            width: 100%;
        }
    }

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
</style>

<div class="container" style="padding-top: 80px; padding-bottom: 40px;">
    <h1 class="page-title">📋Editar categoria</h1>
</h1>

    <div class="form-card">
            <!-- Comprovem si ha errors de validació i els mostrem -->
        @if ($errors->any())
            <div class="alert alert-danger" style="background: rgba(220, 38, 38, 0.2); border: 1px solid rgba(220, 38, 38, 0.5); color: var(--text-color); border-radius: 10px; padding: 15px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.actualitzar', $categoria->id_categoria) }}" method="POST">
            @csrf
            @method('PUT')

            @if(!empty($categoria->id_llista_compra))
                <input type="hidden" name="id_llista_compra" value="{{ $categoria->id_llista_compra }}">
            @endif

            <div class="mb-3">
                <label for="nom_categoria" class="form-label">Nom de la categoria</label>
                <input type="text" name="nom_categoria" id="nom_categoria" class="form-control"
                       value="{{ old('nom_categoria', $categoria->nom_categoria) }}" required>
            </div>

            <div class="buttons-container">
                <button type="submit" class="btn btn-save">Desar canvis</button>
                <a href="{{ route('categories.index', $categoria->id_llista_compra) }}" class="btn btn-cancel">Cancel·lar</a>
            </div>
        </form>
    </div>
</div>
@endsection