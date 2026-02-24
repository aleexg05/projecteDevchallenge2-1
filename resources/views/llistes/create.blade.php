@extends('layouts.app')

@section('títol', 'Crear nova llista')

@section('content')
<style>
/* Títols */
h1, h2, h3, h4, h5 {
    color: var(--text-color);
    text-shadow: none;
}

/* Text general */
body, p, label, span, div {
    color: var(--text-color);
}

/* Formularis */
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
    font-weight: 500;
    margin-bottom: 8px;
}

/* Botons */
.btn {
    padding: 10px 18px;
    border-radius: 6px;
    font-size: 14px;
    text-decoration: none;
    border: 1px solid var(--muted-border);
    background: var(--btn-bg-default);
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

.btn-success {
    border-color: #22c55e;
    color: #fff !important;
    background-color: #22c55e;
}

.btn-success:hover {
    background-color: #16a34a;
    color: #fff !important;
}

.btn-success .btn-icon {
    color: #fff !important;
}

.btn-success, .btn-success span, .btn-success div {
    color: #fff !important;
}

.btn-secondary {
    border-color: var(--muted-border);
    color: var(--danger) !important;
    background-color: var(--bg-page) !important;
}

.btn-secondary:hover {
    background-color: rgba(239, 68, 68, 0.1) !important;
    color: var(--danger) !important;
}

.container {
    max-width: 600px;
    margin: 0 auto;
}

h1 {
    font-size: 32px;
    text-align: center;
    margin-bottom: 36px;
    font-weight: 700;
}

/* Desktop styles for create button */
@media (min-width: 769px) {
    .btn-success,
    .btn-success span,
    .btn-success div,
    .btn-success .btn-icon,
    .text-center .btn-success {
        color: #fff !important;
        background-color: #22c55e !important;
    }
    
    .btn-secondary {
        background-color: var(--bg-page) !important;
        color: var(--danger) !important;
    }
    
    .container {
        max-width: 700px !important;
        padding: 48px !important;
        margin-top: 80px !important;
        margin-bottom: 80px !important;
    }
    
    h1 {
        font-size: 36px;
        margin-bottom: 48px;
    }
    
    .form-label {
        font-size: 18px !important;
    }
    
    .form-control {
        font-size: 16px;
        padding: 14px 18px !important;
    }
    
    .btn {
        font-size: 16px;
        padding: 12px 24px !important;
    }
}

/* Mobile responsive tweaks for the create form
   - Stack buttons vertically on mobile
   - Remove left '+' icon on mobile for the create button
   - Make create button use the primary background with white text on mobile
   - Make cancel button have white background and red text on mobile */
@media (max-width: 768px) {
    .container { max-width: 100% !important; padding: 0 16px; }

    .text-center {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }

    .text-center .btn {
        width: 100%;
        margin: 0 !important;
        padding: 12px 16px;
    }

    /* Create button: primary background, white text, hide the small '+' icon */
    .text-center .btn-success {
        background: var(--btn-bg-primary) !important;
        color: var(--btn-text-primary) !important;
        border: none !important;
        font-weight: 600;
    }
    .text-center .btn-success .btn-icon { display: none !important; }

    /* Cancel button: white background and red text */
    .text-center .btn-secondary {
        background: var(--card-bg) !important; /* white */
        color: var(--danger) !important;
        border: 1px solid var(--muted-border) !important;
    }
}</style>
<div class="container" style="background: #fff; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-top: 60px; margin-bottom: 60px;">
    <h1 class="mb-4">Nova llista de la compra</h1>

    <form action="{{ route('llistes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">Nom de la llista</label>
            <input type="text" name="nom" id="nom" class="form-control" placeholder="Escriu el nom de la llista..." required>
        </div>
        <style>
            /* Larger label + more spacing between label and input */
            .form-label { font-size: 16px; margin-bottom: 14px; }
            .mb-3 .form-control { margin-top: 6px; }
        </style>
        <div class="text-center mt-4" style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
            <button type="submit" class="btn btn-success"><span class="btn-icon" aria-hidden="true">+</span> Crear llista</button>
            <a href="{{ route('llistes.index') }}" class="btn btn-secondary">Cancel·lar</a>
        </div>
    </form>
</div>
@endsection