@extends('layouts.app')

@section('títol', 'Crear categoria')

@section('content')
<style>
    /* Use theme text color */
    * {
        color: var(--text-color);
    }

    .form-control, input, textarea, select {
        background: var(--select-bg);
        border: 1px solid rgba(2,2,2,0.08);
        color: var(--text-color);
        padding: 16px 18px;
        border-radius: 10px;
        transition: all 0.2s ease;
        font-size: 18px;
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
        box-shadow: 0 0 0 0.08rem rgba(33,150,245,0.12);
        outline: none;
    }

    .form-label {
        color: var(--text-color);
        font-weight: 600;
        margin-bottom: 14px;
        font-size: 18px;
        display: block;
    }

    .btn {
        border-radius: 10px;
        font-size: 16px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        background-color: var(--btn-bg-default);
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

    /* ensure any small translucent backgrounds are replaced */
    .alert, .card { background: var(--card-bg); border: 1px solid var(--muted-border); }

    .btn-outline-primary {
        border: none;
        background: linear-gradient(135deg, var(--grad-primary-1), var(--grad-primary-2));
        color: #1a0b2e;
        font-weight: 600;
    }
    .btn-outline-primary:hover {
        background: linear-gradient(135deg, #8b5cf6, #3b82f6);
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

    /* Targeta del formulari */
    .form-card {
        background: var(--card-bg);
        border: 1px solid var(--muted-border);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 8px 32px var(--muted-shadow);
    }

    /* Ensure container elements use card background */
    .container, .form-card, .card { background: var(--card-bg); }

    /* Títol principal */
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

    /* Responsive per mòbil */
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
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
    }
</style>

<div class="container" style="padding-top: 80px; padding-bottom: 40px;">
    <h1 class="page-title">📋Crear categoria</h1>

    <div class="form-card">
        @if ($errors->any())
            <div class="alert alert-danger" style="background: rgba(220, 38, 38, 0.2); border: 1px solid rgba(220, 38, 38, 0.5); color: var(--text-color); border-radius: 10px; padding: 15px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.store', $id_llista) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nom_categoria" class="form-label">Nom de la categoria</label>
                <input type="text" name="nom_categoria" id="nom_categoria" class="form-control" placeholder="Escriu el nom de la categoria..." value="{{ old('nom_categoria') }}" required>
            </div>

            <div class="text-center mt-4 buttons-container">
                <button type="submit" class="btn btn-outline-primary">Guardar categoria</button>
                <a href="{{ route('categories.index', $id_llista) }}" class="btn btn-outline-secondary">Cancel·lar</a>
            </div>
        </form>
    </div>
</div>
@endsection