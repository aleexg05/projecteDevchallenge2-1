@extends('layouts.app')

@section('títol', 'Editar llista de compra')

@section('content')
<style>
    .list-group-item {
        border: 1px solid var(--muted-border);
        border-radius: 8px;
        margin-bottom: 12px;
        background: var(--card-bg);
        padding: 16px;
        transition: all 0.3s ease;
        width: 100%;
        text-align: left;
        cursor: pointer;
        color: var(--text-color);
        font-size: 16px;
    }.text-empty {
    color: var(--text-color);
    opacity: 0.9;
    font-style: italic;
}


    .list-group-item:hover {
        background: var(--card-bg);
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.08);
    }

    .list-group-item.ratllat {
        text-decoration: line-through;
        opacity: 0.6;
        background: var(--card-bg);
    }

    .categoria-nom {
        font-weight: 600;
        font-size: 16px;
        color: #000; /* use black for category/tag titles */
        margin-top: 12px; /* reduced gap to title */
        margin-bottom: 8px;
    }

    .btn {
        border-radius: 6px;
        font-size: 14px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        background-color: var(--btn-bg-default);
        color: var(--btn-text-default);
        transition: all 0.2s ease;
        display: inline-block;
    }

    .btn:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .btn-outline-primary {
        border: none;
        color: #ffffff;
        background-color: #3b82f6;
    }
    .btn-outline-primary:hover {
        background-color: #2563eb;
        color: #ffffff;
    }

    .btn-outline-secondary {
        border: none;
        color: #ffffff;
        background-color: #22c55e;
    }
    .btn-outline-secondary:hover {
        background-color: #16a34a;
        color: #ffffff;
    }

    .btn-productes {
        border: none;
        color: #ffffff;
        background-color: #3b82f6;
    }
    .btn-productes:hover {
        background-color: #2563eb;
        color: #ffffff;
    }

    .btn-categories {
        border: none;
        color: #ffffff;
        background-color: #8b5cf6;
    }
    .btn-categories:hover {
        background-color: #7c3aed;
        color: #ffffff;
    }

    .btn-etiquetes {
        border: none;
        color: #ffffff;
        background-color: #f59e0b;
    }
    .btn-etiquetes:hover {
        background-color: #d97706;
        color: #ffffff;
    }

    .btn-compartir {
        border: none !important;
        color: #ffffff !important;
        background-color: #22c55e !important;
    }
    .btn-compartir:hover {
        background-color: #16a34a !important;
        color: #ffffff !important;
    }

    h1, h3, h4 {
        color: var(--text-color);
    }

    .title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 12px; /* reduced spacing between header and content */
    }

    .title-row h1 {
        margin: 0;
        font-size: 32px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .back-arrow {
        color: var(--grad-primary-1);
        text-decoration: none;
        font-size: 28px;
        font-weight: 300;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        margin: -8px;
    }

    .back-arrow:hover {
        color: var(--btn-text-primary);
        transform: translateX(-4px);
    }

    @media (min-width: 769px) {
        .back-arrow {
            font-size: 36px;
            padding: 12px;
            margin: -12px;
        }
    }

    h4 {
        margin-top: 40px;
        margin-bottom: 20px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .button-group {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: center;
    }
    .button-group .btn {
        margin: 0; /* el gap ja gestiona l'espaiat */
    }

    .header-menu {
        position: relative;
    }

    .header-menu-btn {
        background: transparent;
        border: none;
        color: var(--icon-color);
        border-radius: 6px;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: background 0.2s ease;
    }

    .header-menu-btn:hover {
        background: transparent;
    }

    .header-menu-list {
        position: absolute;
        right: 0;
        top: 46px;
        min-width: 220px;
        z-index: 4000;
        display: none;
        box-shadow: 0 10px 24px rgba(0,0,0,0.12);
        pointer-events: auto;
        box-sizing: border-box;
    }

    .header-menu-list a {
        display: flex;
        align-items: center; /* vertically center icon and text */
        gap: 10px;
        padding: 10px 16px;
        color: var(--text-color);
        background: var(--card-bg);
        border-radius: 6px;
        margin: 0 10px 8px 10px;
        width: calc(100% - 20px);
        box-sizing: border-box;
        text-decoration: none;
        font-size: 15px;
    }

    .header-menu-list a .icon-basket svg {
        width: 18px;
        height: 18px;
        display: block;
        flex: 0 0 18px;
        color: #ffc107;
    }

    .icon-basket, .icon-basket svg {
        color: #ffc107 !important;
    }

    .header-menu-list a:hover { background: rgba(15,23,36,0.04); }

    .fab-add {
        position: fixed;
        right: 20px;
        bottom: 20px;
        padding: 14px 18px;
        border-radius: 999px;
        background: var(--card-bg);
        color: var(--text-color);
        font-weight: 700;
        border: 1px solid var(--muted-border);
        box-shadow: 0 6px 18px rgba(0,0,0,0.04);
        z-index: 2000;
    }

    .fab-add .btn-icon { background: transparent; color: var(--btn-text-primary) !important; }

    .fab-add:hover {
        filter: brightness(0.98);
        background: rgba(15,23,36,0.02);
        color: var(--text-color);
    }

    @media (max-width: 768px) {
        h3 {
            font-size: 20px;
        }

        .fab-add {
            right: 16px;
            bottom: 16px;
            padding: 12px 16px;
        }

        .desktop-actions {
            display: none !important;
        }
        
        .header-menu-btn {
            font-size: 30px !important;
            font-weight: bold;
            width: 48px !important;
            height: 48px !important;
            padding: 8px 12px;
        }
    }

    @media (min-width: 769px) {
        .header-menu {
            display: none !important;
        }

        .desktop-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .desktop-actions .btn {
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .desktop-actions .icon-basket svg {
            width: 18px;
            height: 18px;
            display: block;
            flex: 0 0 18px;
        }
    }
</style>

<div class="container py-4">
    <div class="title-row">
        <h1>
            <a href="{{ route('llistes.index') }}" class="back-arrow">‹</a>
            {{ $llista->nom }}
        </h1>
        <div class="header-menu">
            <button class="header-menu-btn" aria-label="Més opcions" onclick="toggleHeaderMenu(event, 'header-menu')">⋮</button>
            <div id="header-menu" class="header-menu-list">
                <a href="{{ route('productes.index', $llista->id_llista_compra) }}"><span class="icon-basket product-icon" aria-hidden="true">@include('components.icon-basket')</span>{{ $potEditar ?'Gestionar productes' : 'Veure productes' }}</a>
                <a href="{{ route('categories.index', $llista->id_llista_compra) }}">📋 {{ $potEditar ? 'Gestionar categories' : 'Veure categories' }}</a>
                <a href="{{ route('llistes.etiquetas.index', ['id_llista' => $llista->id_llista_compra, 'return_to' => route('llistes.editar', $llista->id_llista_compra)]) }}">🏷️ {{ $potEditar ? 'Gestionar etiquetes' : 'Veure etiquetes' }}</a>
                @if($potEditar)
                <a href="{{ route('llistes.compartir.mostrar', $llista->id_llista_compra) }}">🤝 Compartir</a>
                @endif
            </div>
        </div>
    </div>

    <div class="desktop-actions">
        <a href="{{ route('productes.index', $llista->id_llista_compra) }}" class="btn btn-productes"><span class="icon-basket" aria-hidden="true">@include('components.icon-basket')</span>{{ $potEditar ? 'Gestionar productes' : 'Veure productes' }}</a>
        <a href="{{ route('categories.index', $llista->id_llista_compra) }}" class="btn btn-categories">📋 {{ $potEditar ? 'Gestionar categories' : 'Veure categories' }}</a>
        <a href="{{ route('llistes.etiquetas.index', ['id_llista' => $llista->id_llista_compra, 'return_to' => route('llistes.editar', $llista->id_llista_compra)]) }}" class="btn btn-etiquetes">🏷️ {{ $potEditar ? 'Gestionar etiquetes' : 'Veure etiquetes' }}</a>
        @if($potEditar)
        <a href="{{ route('llistes.compartir.mostrar', $llista->id_llista_compra) }}" class="btn btn-compartir">🤝 Compartir</a>
        @endif
    </div>

    <h3 class="mt-3 mb-3">📋 Categories</h3>

    @php
        $productesPerCategoria = $llista->productes->groupBy(function($producte) {
            return $producte->categoria->nom_categoria ?? 'Sense categoria';
        });
    @endphp

    @forelse($productesPerCategoria as $nomCategoria => $productes)
        <div class="categoria-nom">📋 {{ $nomCategoria }}</div>
        @foreach($productes as $producte)
            <form action="{{ route('productes.toggle', [$llista->id_llista_compra, $producte->id_producte]) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="list-group-item {{ $producte->comprat ? 'ratllat' : '' }}">
                    {{ $producte->nom_producte }}
                </button>
            </form>
        @endforeach
    @empty
        <p class="text-empty">No hi ha productes en aquesta llista.</p>
    @endforelse

    <h3 class="mt-5 mb-3">🏷️ Etiquetes</h3>

    @php
        $productesPerEtiqueta = $llista->productes->groupBy(function($producte) {
            return $producte->etiqueta_producte ?? 'Sense etiqueta';
        });
    @endphp

    @forelse($productesPerEtiqueta as $nomEtiqueta => $items)
        <div class="categoria-nom">🏷️ {{ $nomEtiqueta }}</div>
        @foreach($items as $producte)
            <form action="{{ route('productes.toggle', [$llista->id_llista_compra, $producte->id_producte]) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="list-group-item {{ $producte->comprat ? 'ratllat' : '' }}">
                    {{ $producte->nom_producte }}
                </button>
            </form>
        @endforeach
    @empty
    
        <p class="text-empty">No hi ha productes amb etiquetes.</p>
    @endforelse



    @if($potEditar)
        <a href="{{ route('productes.create', $llista->id_llista_compra) }}" class="fab-add"><span class="btn-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M12 5v14"/><path d="M5 12h14"/></svg></span> Afegir producte</a>
    @endif
</div>
    <!-- Fem un script per a controlar el menú de 3 punts en mòbil. -->

<script>
    function toggleHeaderMenu(event, menuId) {
        event.stopPropagation();
        const menu = document.getElementById(menuId);
        const isOpen = menu.style.display === 'block';
        document.querySelectorAll('.header-menu-list').forEach(m => m.style.display = 'none');
        if (!isOpen) {
            menu.style.display = 'block';
        }
    }

    document.addEventListener('click', () => {
        document.querySelectorAll('.header-menu-list').forEach(m => m.style.display = 'none');
    });
</script>
@endsection
