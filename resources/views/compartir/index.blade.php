@extends('layouts.app')

@section('títol', 'Compartir llista')

@section('content')
<style>
    .btn {
        padding: 12px 20px;
        border-radius: 6px;
        font-size: 15px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        background: var(--btn-bg-default);
        color: var(--btn-text-default);
        transition: all 0.2s ease;
        display: inline-block;
    }

    .btn:hover {
        background-color: rgba(0, 0, 0, 0.04);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--grad-primary-1), var(--grad-primary-2));
        border: none;
    }

    .btn-danger {
        border-color: #ef4444;
        color: #ef4444;
        background-color: rgba(239, 68, 68, 0.08);
    }

    .btn-danger:hover {
        background-color: #ef4444;
        color: var(--btn-text-primary);
    }

    .btn-secondary {
        border-color: #6b7280;
        color: #d1d5db;
        background-color: rgba(107, 114, 128, 0.1);
    }

    .btn-secondary:hover {
        background-color: #6b7280;
        color: var(--btn-text-primary);
    }

    .card {
        border: 1px solid var(--muted-border);
        border-radius: 12px;
        background: var(--card-bg);
        margin-bottom: 24px;
        padding: 28px; /* increased inner padding */
        box-shadow: 0 6px 18px var(--muted-shadow);
    }

    /* Text padding inside cards: small horizontal padding to avoid text feeling glued */
    .card p,
    .card .form-label,
    .card .form-text,
    .card .user-info p,
    .card h3,
    .card h4,
    .card .alert {
        padding-left: 8px;
        padding-right: 8px;
    }

    /* Make selects and buttons inside cards have comfortable horizontal padding */
    .card .form-select,
    .card button,
    .card .btn {
        padding-left: 12px !important;
        padding-right: 12px !important;
        min-height: 44px;
        box-sizing: border-box;
    }

    /* Add lateral margins to selects so they are not glued to the card edges */
    .card .form-select { margin-left: 8px; margin-right: 8px; width: calc(100% - 16px); }

    /* Add lateral margin to the share button (desktop) */
    .card form .btn { margin-left: 8px; margin-right: 8px; }

    /* Add separation between consecutive cards */
    .card + .card { margin-top: 16px; }

    /* Make the back arrow touch-friendly and visually separated */
    .page-title .back-arrow {
        padding: 8px 10px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 8px;
    }

    .alert {
        border-radius: 8px;
        border: 1px solid var(--muted-border);
        padding: 12px 16px;
        margin-bottom: 20px;
        background: rgba(0,0,0,0.02);
    }

    .alert-success {
        background: rgba(34, 197, 94, 0.08);
        border-color: rgba(34,197,94,0.18);
        color: var(--text-color);
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.08);
        border-color: rgba(239,68,68,0.18);
        color: var(--text-color);
    }

    h1,
    h2,
    h3 {
        color: var(--text-color);
        margin-bottom: 20px;
    }

    /* Page title with back arrow */
    .page-title {
        font-size: 28px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 6px; /* closer to the arrow */
        color: var(--text-color);
        margin-bottom: 18px;
    }
    .page-title .back-arrow {
        padding: 8px 10px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        margin-left: 12px; /* keep some space from the left edge */
        margin-right: 6px; /* small gap to the title */
    }
    .back-arrow {
        color: var(--grad-primary-1);
        text-decoration: none;
        font-size: 26px;
        font-weight: 300;
        transition: all 0.18s ease;
        display: inline-flex;
        align-items: center;
    }
    .back-arrow:hover { color: var(--btn-text-primary); transform: translateX(-4px); }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        color: #d1d5db;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--muted-border);
        border-radius: 6px;
        background-color: var(--select-bg);
        color: var(--text-color);
        font-size: 15px;
    }

    .form-select option {
        background-color: var(--select-bg);
        color: var(--text-color);
    }

    .user-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid var(--muted-border);
        border-radius: 8px;
        padding: 16px;
        background: var(--card-bg);
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }

    .user-card:hover {
        background: var(--card-bg);
        transform: translateX(5px);
    }

    .user-info h4 {
        margin: 0 0 4px 0;
        color: var(--text-color);
        font-size: 16px;
    }

    .user-info p {
        margin: 0;
        color: var(--muted-text, #9ca3af);
        font-size: 14px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .flex-end {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    /* Add right margin to select and buttons inside user-card for visual balance */
    .user-card .d-flex {
        gap: 12px;
        align-items: center;
    }
    .user-card .d-flex .form-select {
        margin-right: 8px;
    }
    .user-card .d-flex .btn {
        margin-right: 8px;
    }

    /* Més espai superior pel botó d'eliminar accés */
    .btn-delete-access {
        margin-top: 12px;
        margin-right: 8px; /* separació respecte a altres controls / marges */
    }

    /* Responsive: ajustar cards, usuari i formularis en pantalles petites (més espai i tactil) */
    @media (max-width: 768px) {
        /* Use margins on card elements to create lateral whitespace instead of container padding */
        .container { padding-top: 24px; padding-bottom: 24px; }
        .card { padding: 24px; margin: 0 18px 18px 18px; border-radius: 12px; max-width: 720px; }
        .card h3 { font-size: 18px; margin-bottom: 12px; }

        /* Slightly larger text padding on tablet/mobile */
        .card p,
        .card .form-label,
        .card .form-text,
        .card .user-info p,
        .card h3,
        .card h4,
        .card .alert {
            padding-left: 12px;
            padding-right: 12px;
        }

        /* Apilar la targeta d'usuari */
        .user-card {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
            padding: 14px;
        }

        /* Fer que el wrapper d'accions s'apili i ocupi tot l'amplada */
        .user-card .d-flex {
            flex-direction: column;
            gap: 10px;
            align-items: stretch;
            width: 100%;
        }

        .user-card .d-flex form { width: 100%; }

        /* El select per canviar rol passa a ocupar tota l'amplada (amb marges laterals compensats) */
        .user-card .d-flex .form-select { width: calc(100% - 16px); display: block; margin-left: 8px; margin-right: 8px; margin-bottom: 8px; box-sizing: border-box; }

        /* Botons full width en mòbil (amb marges laterals compensats) */
        .user-card .d-flex .btn { width: calc(100% - 16px); margin-left: 8px; margin-right: 8px; box-sizing: border-box; }
        .card form .btn { margin-left: 12px; margin-right: 12px; width: calc(100% - 24px); }

        /* Inputs i selects més fàcils de tocar */
        input.form-control, textarea, .form-select { min-height: 44px; padding: 12px; box-sizing: border-box; }

        /* Ensure cards and small panels use white containers */
        .card, .user-card { background: var(--card-bg); border: 1px solid var(--muted-border); }

        /* Estils per alerts: més separació */
        .alert { margin-top: 12px; margin-bottom: 12px; }

        /* Mantenir text compacte però llegible */
        h1 { font-size: 20px; }
        p, .form-label { font-size: 14px; }
    }

    @media (max-width: 480px) {
        /* Use margins on cards for side spacing on small phones */
        .container { padding-top: 20px; padding-bottom: 20px; }
        .card { padding: 20px; margin: 0 14px; }
        h1 { font-size: 18px; }
        .card h3 { font-size: 16px; }

        /* Extra padding on very small screens for readability */
        .card p,
        .card .form-label,
        .card .form-text,
        .card .user-info p,
        .card h3,
        .card h4,
        .card .alert {
            padding-left: 14px;
            padding-right: 14px;
        }

        /* Assegurar que els elements no toquin les vores */
        .container, .card { -webkit-padding-start: 0; -webkit-padding-end: 0; }

        /* Espais extra entre elements */
        .user-card { gap: 12px; padding: 12px; }
        .user-card .d-flex .form-select, .user-card .d-flex .btn { font-size: 15px; }

        /* Page-specific: force readable black text inside the compartir page, but DO NOT affect button text */
        .page-share h1, .page-share h3, .page-share h4, .page-share p, .page-share label, .page-share .form-label, .page-share .user-card .user-info h4, .page-share .user-card .user-info p, .page-share .card {
            color: #000 !important;
        }
        /* Also ensure form input/select text is black */
        .page-share input, .page-share select, .page-share textarea, .page-share option, .page-share .form-control, .page-share .form-select { color: #000 !important; }
    }
</style>

<div class="container page-share">
    <h1 class="page-title">
        <a href="{{ route('llistes.index') }}" class="back-arrow">‹</a>
        Compartir llista
    </h1>

    <!-- Missatges -->
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Formulari per compartir amb nous usuaris -->
    <div class="card">
        <h3>Compartir amb un usuari</h3>

        @if ($altresUsuaris->isEmpty())
        <p style="color: #9ca3af;">No hi ha més usuaris per compartir aquesta llista.</p>
        @else
        <form action="{{ route('llistes.compartir', $llista->id_llista_compra) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="user_id" class="form-label">Selecciona un usuari</label>
                <select name="user_id" id="user_id" required class="form-select">
                    <option value="">-- Selecciona un usuari --</option>
                    @foreach ($altresUsuaris as $usuari)
                    <option value="{{ $usuari->id }}">
                        {{ $usuari->name }} ({{ $usuari->email }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="rol" class="form-label">Permisos</label>
                <select name="rol" id="rol" required class="form-select">
                    <option value="visualitzador">Visualitzador (només lectura)</option>
                    <option value="administrador">Administrador (pot editar)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-share">Compartir</button>
        </form>
        @endif
    </div>

    <!-- Llista d'usuaris amb qui ja s'ha compartit -->
    <div class="card">
        <h3>Usuaris amb accés ({{ $usuarisCompartits->count() }})</h3>

        @if ($usuarisCompartits->isEmpty())
        <p style="color: #9ca3af;">Aquesta llista no està compartida amb cap usuari.</p>
        @else
        @foreach ($usuarisCompartits as $usuari)
        <div class="user-card">
            <div class="user-info">
                <h4>{{ $usuari->name }}</h4>
                <p>{{ $usuari->email }}</p>
                <p style="color: #60a5fa; font-size: 13px; margin-top: 4px;">
                    {{ $usuari->pivot->rol == 'administrador' ? '👑 Administrador' : '👁️ Visualitzador' }}
                </p>
            </div>
            <div class="d-flex gap-2" style="align-items: center;">
                <form action="{{ route('llistes.canviar-rol', [$llista->id_llista_compra, $usuari->id]) }}"
                    method="POST" style="margin: 0;">
                    @csrf
                    @method('PUT')
                    <select name="rol" class="form-select" onchange="this.form.submit()">
                        <option value="visualitzador" {{ $usuari->pivot->rol == 'visualitzador' ? 'selected' : '' }}>
                            Visualitzador
                        </option>
                        <option value="administrador" {{ $usuari->pivot->rol == 'administrador' ? 'selected' : '' }}>
                            Administrador
                        </option>
                    </select>
                </form>
                <form action="{{ route('llistes.deixar-compartir', [$llista->id_llista_compra, $usuari->id]) }}"
                    method="POST"
                    onsubmit="return confirm('Estàs segur que vols deixar de compartir amb aquest usuari?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete-access">
                        Eliminar Accés
                    </button>
                </form>
            </div>
        </div>
        @endforeach
        @endif
    </div>

    <!-- Back button removed; restored as back arrow next to title -->
</div>
@endsection