@extends('layouts.app')

@section('títol', 'Les meves llistes de compra')

@section('content')
<style>
    .button-group {
        display: flex;
        justify-content: center;
        gap: 32px;
        margin-bottom: 40px;
    }

    .header-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        margin-bottom: 24px;
    }
    .header-actions h1 { margin: 0 0 16px 0; font-size: 32px; font-weight: 700; color: var(--text-color); }
    .header-actions .actions { display: flex; gap: 12px; align-items: center; align-self: flex-end; }

    .create-button {
        text-align: right;
        margin-right: 60px;
        margin-bottom: 32px;
    }

    .btn {
        border-radius: 6px;
        font-size: 15px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        background: var(--btn-bg-primary);
        color: var(--btn-text-primary);
        transition: all 0.2s ease;
        display: inline-block;
        margin-left: 20px;
        margin-bottom: 20px;
    }

    .btn:hover {
        filter: brightness(0.95);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
    }

    .btn-outline-primary {
        border-color: var(--btn-bg-primary);
        color: var(--btn-bg-primary);
        background-color: transparent;
    }

    .btn-outline-primary:hover {
        background-color: var(--btn-bg-primary);
        color: var(--btn-text-primary);
    }

    .btn-outline-primary.active {
        background-color: var(--btn-bg-primary);
        color: var(--btn-text-primary);
    }

    .btn-outline-secondary {
        border-color: var(--btn-bg-primary);
        color: var(--btn-bg-primary);
        background-color: transparent;
    }

    .btn-outline-secondary:hover {
        background-color: var(--btn-bg-primary);
        color: var(--btn-text-primary);
    }

    .btn-outline-secondary.active {
        background-color: var(--btn-bg-primary);
        color: var(--btn-text-primary);
    }

    .btn-outline-warning {
        border-color: #ffc107;
        color: #ffc107;
        background-color: rgba(255, 193, 7, 0.1);
    }

    .btn-outline-warning:hover {
        background-color: #ffc107;
        color: #000;
    }

    .btn-outline-danger {
        border-color: #ef4444;
        color: #ef4444;
        background-color: rgba(239, 68, 68, 0.1);
    }

    .btn-outline-danger:hover {
        background-color: #ef4444;
        color: var(--btn-text-primary);
    }

    .btn-outline-orange {
        border-color: #fb923c;
        color: #fb923c;
        background-color: rgba(251, 146, 60, 0.1);
    }

    .btn-outline-orange:hover {
        background-color: #fb923c;
        color: var(--btn-text-primary);
    }

    .btn-main {
        border: none;
        background: var(--btn-bg-primary);
        color: var(--btn-text-primary);
        font-weight: 600;
    }

    .btn-main:hover {
        background: linear-gradient(135deg, #8b5cf6, #3b82f6);
        color: var(--btn-text-primary);
    }

    .fab-add {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: auto;
        padding: 12px 20px;
        border-radius: 999px;
        background: var(--btn-bg-primary);
        color: var(--btn-text-primary);
        font-weight: 700;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        text-decoration: none;
        font-size: 15px;
        cursor: pointer;
        z-index: 2000;
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .fab-add:hover { transform: translateY(-4px); filter: brightness(0.95); color: var(--btn-text-primary); }

    @media (min-width: 769px) {
        .button-group { display: none; }
        .fab-add { display: none !important; }
        .header-actions { flex-direction: column; align-items: flex-start; gap: 0; margin-bottom: 24px; }
        .header-actions .actions { margin-top: 0; align-self: flex-end; }

        .mobile-actions-container,
        .mobile-actions-btn,
        .mobile-actions-menu {
            display: none !important;
        }

        #seccio-meves,
        #seccio-compartides {
            display: none !important;
        }

        .mobile-llistes {
            display: block !important;
        }

        .mobile-llistes h1 {
            display: none !important;
        }

        .mobile-llistes .inline-actions {
            display: flex !important;
            gap: 16px;
            align-items: center;
            margin-left: 16px;
        }

        .mobile-llistes .inline-actions .btn {
            margin: 8px 0;
            padding: 10px 18px;
            font-size: 14px;
        }

        .mobile-llistes .inline-actions .btn-edit {
            background: #eab308 !important;
            color: #ffffff !important;
            border: none !important;
        }
        .mobile-llistes .inline-actions .btn-edit:hover {
            background: #ca8a04 !important;
        }

        .mobile-llistes .inline-actions .btn-share {
            background: #22c55e !important;
            color: #ffffff !important;
            border: none !important;
        }
        .mobile-llistes .inline-actions .btn-share:hover {
            background: #16a34a !important;
        }

        .mobile-llistes .inline-actions .btn-delete {
            background: var(--bg-page) !important;
            color: #ef4444 !important;
            border: 1px solid var(--muted-border) !important;
        }
        .mobile-llistes .inline-actions .btn-delete:hover {
            background: rgba(15,23,36,0.03) !important;
            color: #ef4444 !important;
        }
    }

    @media (max-width: 768px) {
        .fab-add { right: 16px; bottom: 16px; padding: 12px 20px; width: auto; height: auto; justify-content: center; }
        .fab-add .btn-icon { margin-right: 4px; width: 22px; height: 22px; font-size: 18px; display:inline-flex; align-items:center; justify-content:center; }
        .fab-add .fab-label { display: inline; }

        .header-actions .actions { display: none; }

        .mobile-llistes .inline-actions {
            display: none !important;
        }
    }

    .btn-top {
        padding: 12px 20px;
        border-radius: 6px;
        font-size: 15px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        color: var(--btn-text-primary);
        transition: all 0.2s ease;
        display: inline-block;
        margin-left: 12px;
    }

    .btn-top:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.3); }

    .btn-top-main { border: none; background: var(--btn-bg-primary); color: var(--btn-text-primary); font-weight: 600; }
    .btn-top-main:hover { filter: brightness(0.95); color: var(--btn-text-primary); }

    .btn-top-secondary { border-color: var(--grad-primary-2); color: var(--grad-primary-2); background-color: rgba(96,165,250,0.1); }
    .btn-top-secondary:hover { background-color: #60a5fa; color: #0f3460; }

    #nomLlista {
        margin-left: 20px;
        margin-bottom: 40px;
        color: var(--text-color);
        font-size: 18px;
    }

    #botoEditar {
        margin-top: 10px;
    }

    .list-group-item {
        border: 1px solid var(--muted-border);
        border-radius: 8px;
        margin-bottom: 12px;
        background: var(--card-bg);
        transition: all 0.3s ease;
    }

    .list-group-item:hover {
        background: var(--card-bg);
        transform: translateX(5px);
    }

    @media (min-width: 769px) {
        .list-group-item > .d-flex {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            gap: 10px;
            align-items: center;
            margin-left: auto;
            width: auto;
        }

        .list-group-item > .d-flex > form {
            margin: 0;
        }
        .list-group-item > .d-flex > a.btn,
        .list-group-item > .d-flex > form > button,
        .list-group-item > .d-flex > button {
            margin-left: 0;
            margin-bottom: 0;
            min-width: 0;
            padding: 6px 10px;
            box-sizing: border-box;
        }

        .list-group-item > .d-flex > a.btn-outline-warning {
            background: var(--btn-bg-primary) !important;
            color: var(--btn-text-primary) !important;
            border: none !important;
        }

        .list-group-item > .d-flex > a.btn-outline-primary {
            background: #34a853 !important;
            color: #ffffff !important;
            border: none !important;
        }
        .list-group-item > .d-flex > a.btn-outline-primary:hover {
            filter: brightness(0.95);
        }

        .list-group-item > .d-flex > form > button.btn-danger {
            background: var(--bg-page) !important;
            color: #ef4444 !important;
            border: 1px solid var(--muted-border) !important;
        }
        .list-group-item > .d-flex > form > button.btn-danger:hover {
            background: rgba(15,23,36,0.03) !important;
        }

    }

    @media (max-width: 768px) {
        .list-group-item .d-flex { flex-direction: column; gap: 10px; align-items: stretch; }
        .list-group-item .d-flex > a.btn,
        .list-group-item .d-flex > form > button,
        .list-group-item .d-flex > button {
            width: 100%;
            min-width: auto;
            padding: 12px 16px;
        }
        .list-group-item .d-flex { margin-top: 12px; }
    }

    .alert {
        border-radius: 8px;
        border: 1px solid var(--muted-border);
        background: rgba(0,0,0,0.02);
        color: var(--text-color);
    }

    .alert a {
        color: var(--btn-bg-primary);
        text-decoration: underline;
    }

    .alert a:hover {
        color: rgba(33,150,245,0.95);
    }

    h1 {
        color: var(--text-color);
        text-align: center;
        margin-bottom: 30px;
        font-weight: 600;
        text-shadow: none;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .llista-info {
        font-size: 13px;
        color: #000;
        margin-left: 20px;
        margin-top: 5px;
    }

    .section {
        display: none;
    }

    .section.active {
        display: block;
    }

    .mobile-llistes {
        display: none;
    }

    .mobile-menu-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0);
        display: none;
        z-index: 2147479000;
        pointer-events: auto;
    }

    @media (max-width: 768px) {
        .list-group {
            position: relative;
            overflow: visible;
            z-index: 1;
        }

        .button-group,
        #seccio-meves,
        #seccio-compartides {
            display: none !important;
        }

        .mobile-llistes {
            display: block;
        }

        .create-button {
            margin: 0 0 20px 0;
            text-align: left;
        }

        h1 {
            margin-bottom: 16px;
        }

        .list-group-item {
            position: relative;
            cursor: pointer;
            margin: 0 14px 12px 14px;
            padding: 16px 80px 16px 16px; 
            border-radius: 10px;
            overflow: visible;
            z-index: 2;
        }

        .list-group-item.shared {
            position: relative;
            cursor: pointer;
            z-index: 2;
            overflow: visible;
            transform: none !important;
            box-shadow: none !important;
            margin: 0 14px 12px 14px;
            padding: 16px 80px 16px 16px;
            border-radius: 10px;
        }

        #nomLlista { margin-left: 0; font-size: 16px; display:block; }
        .llista-info { margin-left: 0; margin-top: 6px; font-size: 13px; color: #000; }

        .mobile-actions-container {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 9998;
        }

        .mobile-actions-btn {
            background: transparent;
            border: none;
            color: #000;
            border-radius: 6px;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: bold;
            transition: background 0.2s ease;
        }

        .mobile-actions-btn:hover {
            background: transparent;
        }

        .mobile-actions-menu {
            position: fixed;
            left: auto;
            top: 0;
            background: #fff !important;
            border: 1px solid var(--muted-border);
            border-radius: 8px;
            padding: 8px 0;
            min-width: 180px;
            max-width: calc(100vw - 32px);
            max-height: 70vh;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
            display: none;
            z-index: 2147480000;
            overflow: auto;
            pointer-events: auto;
            box-sizing: border-box;
        }

        .header-actions .actions { display: none !important; }
        .mobile-llistes h1 { display: none !important; }

        .mobile-actions-menu a,
        .mobile-actions-menu button {
            width: calc(100% - 20px);
            text-align: left;
            background: var(--card-bg);
            border: none;
            color: var(--text-color);
            padding: 10px 14px;
            font-size: 14px;
            display: block;
            border-radius: 6px;
            margin: 0 10px 8px 10px;
            box-sizing: border-box;
        }

        .mobile-actions-menu a:last-child,
        .mobile-actions-menu button:last-child { margin-bottom: 0; }

        .mobile-actions-menu a:hover,
        .mobile-actions-menu button:hover {
            background: rgba(15,23,36,0.04);
        }

        .mobile-actions-menu .btn {
            background: var(--card-bg) !important;
            color: var(--text-color) !important;
            border: none !important;
            width: calc(100% - 20px) !important;
            display: block !important;
            padding: 10px 14px !important;
            margin: 0 10px 8px 10px !important;
            text-align: left !important;
            border-radius: 6px !important;
            box-sizing: border-box;
        }

        .mobile-actions-menu form {
            margin: 0;
        }
    }
</style>

<div class="container py-4">
   
    <div class="header-actions">
        <h1 class="page-title">Les meves llistes</h1>
        <div class="actions">
            <a href="{{ route('llistes.create') }}"  class="btn-top btn-top-main"><span class="btn-icon" aria-hidden="true">+</span>Crear llista</a>
        </div>
    </div>


    <div class="button-group text-center mb-5">
        <a href="#" class="btn btn-outline-primary" onclick="mostrarSeccio('meves'); return false;" id="btn-meves">Les meves llistes</a>
 
    </div>

    <!-- Vista per a mòbil -->
    <div class="mobile-llistes">
        <h1 style="margin-left: 16px;">Les meves llistes</h1>

        <div id="mobile-menu-overlay" class="mobile-menu-overlay"></div>

        @php
            $totesLlistes = [];
            foreach ($llistes as $llista) {
                $totesLlistes[] = ['tipus' => 'meva', 'llista' => $llista];
            }
            foreach ($llistesCompartides as $llista) {
                $totesLlistes[] = ['tipus' => 'compartida', 'llista' => $llista];
            }
        @endphp

        @if(count($totesLlistes))
        <ul class="list-group">
            @foreach($totesLlistes as $index => $item)
            @php $llista = $item['llista']; @endphp

             <!-- Aqui mostrem les llistes personals i les compartides -->
            <li class="list-group-item d-flex justify-content-between align-items-center {{ $item['tipus'] === 'compartida' ? 'shared' : '' }}" onclick="window.location='{{ route('llistes.editar', $llista->id_llista_compra) }}'">
                <div>
                    <strong id="nomLlista">{{ $llista->nom }}</strong>
                    <div class="llista-info">
                        {{ $llista->productes_count }} productes
                        @if($item['tipus'] === 'compartida')
                            @if($llista->pivot->rol === 'visualitzador')
                                · <span style="color: #60a5fa;">👁️ Visualitzador</span>
                            @else
                                · <span style="color: var(--grad-primary-1);">✏️ Administrador</span>
                            @endif
                        @else
                            @if($llista->usuarisCompartits && $llista->usuarisCompartits->count() > 0)
                            · Compartida amb {{ $llista->usuarisCompartits->count() }} {{ $llista->usuarisCompartits->count() == 1 ? 'persona' : 'persones' }}
                            @endif
                        @endif
                    </div>
                </div>

                <div class="inline-actions" onclick="event.stopPropagation();">
                    @if($item['tipus'] === 'meva')
                        <a href="{{ route('llistes.editar', $llista->id_llista_compra) }}" class="btn btn-edit">Editar</a>
                        <a href="{{ route('llistes.compartir.mostrar', $llista->id_llista_compra) }}" class="btn btn-share">Compartir</a>
                        <form action="{{ route('llistes.eliminar', $llista->id_llista_compra) }}" method="POST" onsubmit="return confirm('Segur que vols eliminar aquesta llista?');" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Eliminar</button>
                        </form>
                    @else
                        <a href="{{ route('llistes.editar', $llista->id_llista_compra) }}" class="btn btn-edit">{{ $llista->pivot->rol === 'administrador' ? 'Editar' : 'Veure' }}</a>
                        <form action="{{ route('llistes.sortir', $llista->id_llista_compra) }}" method="POST" onsubmit="return confirm('Estàs segur que vols sortir d\'aquesta llista compartida?');" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Sortir</button>
                        </form>
                    @endif
                </div>

                <!-- Menú 3 punts per mòbil -->
                <div class="mobile-actions-container" onclick="event.stopPropagation();">
                    <button class="mobile-actions-btn" aria-label="Més opcions" onclick="toggleMobileMenu(event, 'menu-{{ $index }}')">⋮</button>
                    <div id="menu-{{ $index }}" class="mobile-actions-menu">
                        @if($item['tipus'] === 'meva')
                            <a href="{{ route('llistes.editarNom', $llista->id_llista_compra) }}">Canviar nom</a>
                            <a href="{{ route('llistes.compartir.mostrar', $llista->id_llista_compra) }}">Compartir</a>
                            <form action="{{ route('llistes.eliminar', $llista->id_llista_compra) }}" method="POST" onsubmit="return confirm('Segur que vols eliminar aquesta llista?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-default">Eliminar</button>
                            </form>
                        @else
                            <form action="{{ route('llistes.sortir', $llista->id_llista_compra) }}" method="POST" onsubmit="return confirm('Estàs segur que vols sortir d\'aquesta llista compartida?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Sortir</button>
                            </form>
                        @endif
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
        @else
        <div class="alert alert-info text-center">
            No tens cap llista disponible.
        </div>
        @endif
    </div>

    <a href="{{ route('llistes.create') }}" class="fab-add"><span class="btn-icon" aria-hidden="true" style="margin-right:4px;">+</span><span class="fab-label">Crear llista</span></a>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div id="seccio-meves" class="section active">
        @if($llistes->count())
        <ul class="list-group">
            @foreach($llistes as $llista)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong id="nomLlista">{{ $llista->nom }}</strong>
                    <div class="llista-info">
                        {{ $llista->productes_count }} productes
                        @if($llista->usuarisCompartits && $llista->usuarisCompartits->count() > 0)
                        · Compartida amb {{ $llista->usuarisCompartits->count() }} {{ $llista->usuarisCompartits->count() == 1 ? 'persona' : 'persones' }}
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a id="botoEditar" href="{{ route('llistes.editar', $llista->id_llista_compra) }}" class="btn btn-sm btn-outline-warning">
                        Editar
                    </a>
                    <a href="{{ route('llistes.compartir.mostrar', $llista->id_llista_compra) }}" class="btn btn-sm btn-outline-primary">
                        Compartir
                    </a>
                    <form action="{{ route('llistes.eliminar', $llista->id_llista_compra) }}" method="POST" onsubmit="return confirm('Segur que vols eliminar aquesta llista?');">
                        @csrf
                        @method('DELETE')
                        <button id="botoEliminar" type="submit" class="btn btn-sm btn-danger">
                            Eliminar
                        </button>
                    </form>
                </div>
            </li>
            @endforeach
        </ul>
        @else
        <div class="alert alert-info text-center">
            No tens cap llista creada. <a href="{{ route('llistes.create') }}">Crea una nova llista</a>.
        </div>
        @endif
    </div>

    <div id="seccio-compartides" class="section">
        @if($llistesCompartides->count())
        <ul class="list-group">
            @foreach($llistesCompartides as $llista)
            <li class="list-group-item d-flex justify-content-between align-items-center shared">
                <div>
                    <strong id="nomLlista">{{ $llista->nom }}</strong>
                    <div class="llista-info">
                        {{ $llista->productes_count }} productes
                        @if($llista->pivot->rol === 'visualitzador')
                            · <span style="color: #60a5fa;">👁️ Visualitzador</span>
                        @else
                            · <span style="color: var(--grad-primary-1);">✏️ Administrador</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('llistes.editar', $llista->id_llista_compra) }}" class="btn btn-sm btn-outline-warning">
                        {{ $llista->pivot->rol === 'administrador' ? 'Editar' : 'Veure' }}
                    </a>
                    <form action="{{ route('llistes.sortir', $llista->id_llista_compra) }}" method="POST" onsubmit="return confirm('Estàs segur que vols sortir d\'aquesta llista compartida?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-orange">
                            Sortir
                        </button>
                    </form>
                </div>
            </li>
            @endforeach
        </ul>
        @else
        <div class="alert alert-info text-center">
            No tens cap llista compartida amb tu.
        </div>
        @endif
    </div>
</div>
    <!-- Fem un script per a controlar el menú de 3 punts en mòbil. -->

<script>
    function mostrarSeccio(tipus) {
        document.getElementById('seccio-meves').classList.remove('active');
        document.getElementById('seccio-compartides').classList.remove('active');

   
        document.getElementById('btn-meves').classList.remove('active');
        document.getElementById('btn-compartides').classList.remove('active');

     
        if (tipus === 'meves') {
            document.getElementById('seccio-meves').classList.add('active');
            document.getElementById('btn-meves').classList.add('active');
        } else {
            document.getElementById('seccio-compartides').classList.add('active');
            document.getElementById('btn-compartides').classList.add('active');
        }
    }

  
    document.getElementById('btn-meves').classList.add('active');
</script>
<!-- Aqui vam fer un script per a controlar com es comporta el menu de 3 punts -->
<script>
   
    function toggleMobileMenu(event, menuId) {
        event.stopPropagation();
        const menu = document.getElementById(menuId);
        const overlay = document.getElementById('mobile-menu-overlay');
        const isOpen = menu.style.display === 'block';

 
        document.querySelectorAll('.mobile-actions-menu').forEach(m => {
            if (m.style.display === 'block') {
                const phId = m.id + '-ph';
                const placeholder = document.getElementById(phId);
                if (placeholder) {
                    placeholder.parentNode.insertBefore(m, placeholder);
                    placeholder.remove();
                }
            }
            m.style.display = 'none';
        });
        if (overlay) overlay.style.display = 'none';

        if (!isOpen) {
            const btn = event.currentTarget;
            const rect = btn.getBoundingClientRect();
            menu.style.display = 'block';
            menu.style.zIndex = '2147480000';
            menu.style.pointerEvents = 'auto';

            const placeholderId = menuId + '-ph';
            let placeholder = document.getElementById(placeholderId);
            if (!placeholder) {
                placeholder = document.createElement('span');
                placeholder.id = placeholderId;
                menu.parentNode.insertBefore(placeholder, menu);
            }
            document.body.appendChild(menu);
            if (overlay) overlay.style.display = 'block';

            const menuWidth = menu.offsetWidth || 200;
            const menuHeight = menu.offsetHeight || 120;
            let left = rect.right - menuWidth;
            if (left < 8) left = 8;
            if (left + menuWidth > window.innerWidth - 8) {
                left = window.innerWidth - menuWidth - 8;
            }
            let top = rect.bottom + 8;
            if (top + menuHeight > window.innerHeight - 8) {
                top = window.innerHeight - menuHeight - 8;
            }
            menu.style.left = `${left}px`;
            menu.style.top = `${top}px`;
        } else {
            const placeholder = document.getElementById(menuId + '-ph');
            if (placeholder) {
                placeholder.parentNode.insertBefore(menu, placeholder);
                placeholder.remove();
            }
            menu.style.display = 'none';
            if (overlay) overlay.style.display = 'none';
        }
    }

    document.addEventListener('click', () => {
        document.querySelectorAll('.mobile-actions-menu').forEach(m => {
            const phId = m.id + '-ph';
            const placeholder = document.getElementById(phId);
            if (placeholder) {
                placeholder.parentNode.insertBefore(m, placeholder);
                placeholder.remove();
            }
            m.style.display = 'none';
        });
        const overlay = document.getElementById('mobile-menu-overlay');
        if (overlay) overlay.style.display = 'none';
    });
</script>
@endsection