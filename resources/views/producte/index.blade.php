@extends('layouts.app')

@section('títol', 'Gestionar productes')

@section('content')
<style>
    /* Títols */
    h1 {
        color: var(--text-color);
        margin-bottom: 0;
        font-size: 42px; /* més gran */
        font-weight: 400; /* no tant bold */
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
        margin-right: 12px;
        padding: 8px;
        margin-left: -8px;
    }

    .back-arrow:hover {
        color: #60a5fa;
        transform: translateX(-4px);
    }

    @media (min-width: 769px) {
        .back-arrow {
            font-size: 36px;
            padding: 12px;
            margin-left: -12px;
        }
    }

    .header-menu {
        position: absolute; /* fixat respecte al header-actions */
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        display: inline-block;
        z-index: 5000;
    }

    .header-menu-btn {
        background: none;
        border: none;
        color: var(--icon-color);
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        cursor: pointer;
    }

    .header-menu-btn:hover {
        background: rgba(0,0,0,0.03);
    }

    .header-menu-list {
        position: absolute;
        right: 0;
        top: 44px;
        min-width: 180px;
        z-index: 4000;
        display: none;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        pointer-events: auto;
        box-sizing: border-box;
    }

    .header-menu-list a {
        display: block;
        padding: 12px 14px;
        color: var(--text-color);
        background: var(--card-bg);
        border-radius: 6px;
        margin: 0 10px 8px 10px;
        width: calc(100% - 20px);
        box-sizing: border-box;
        text-decoration: none;
    }
    .header-menu-list a:hover { background: rgba(15,23,36,0.04); }

    /* Badges for category and tag: page background with black text for contrast */
    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 14px;
        color: #000; /* black text */
        margin-right: 16px; /* increased spacing between badges */
        margin-top: 8px; /* vertical spacing for stacked badges */
        background: var(--bg-page); /* match page background */
        border: 1px solid var(--muted-border);
    }
    .badge-category, .badge-tag { background: var(--bg-page); color: #000; border: 1px solid var(--muted-border); }

    /* FAB (Add product) - blue background with white plus icon */
    .fab-add.btn-save {
        background: var(--btn-bg-primary) !important; /* primary blue */
        color: var(--btn-text-primary) !important; /* white */
        border: none !important;
        box-shadow: 0 8px 28px rgba(37,99,235,0.12) !important;
    }
    .fab-add.btn-save .btn-icon { color: var(--btn-text-primary) !important; background: transparent !important; }
    .fab-add.btn-save .btn-icon svg { stroke: currentColor; fill: none; }

    .product-meta { margin-top: 8px; }

.alert {
    padding-left:20px;

}
    /* Text general */
    body, p, label, span, div, strong {
        color: var(--text-color);
    }

    .text-muted {
       
        color: rgba(2, 2, 2, 0.6) !important;
    }

    /* Botons generals */
    .btn {
        margin-top:20px;
        border-radius: 6px;
        font-size: 14px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        background: var(--btn-bg-default);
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
        border-color: var(--grad-primary-1);
        color: var(--grad-primary-1);
        background-color: var(--grad-primary-10);
    }
    .btn-outline-primary:hover {
        background-color: var(--grad-primary-1);
        color: #1a0b2e;
    }

    .btn-outline-secondary {
        border-color: #60a5fa;
        color: #60a5fa;
        background-color: rgba(96, 165, 250, 0.1);
    }
    .btn-outline-secondary:hover {
        background-color: #60a5fa;
        color: #0f3460;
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

    /* Botons d'acció coherents (crear / tornar) */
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

    .btn-top:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .btn-top-main {
        border: none;
        background: var(--btn-bg-primary);
        color: var(--btn-text-primary);
        font-weight: 600;
    }

    .btn-top-main:hover {
        filter: brightness(0.95);
        color: var(--btn-text-primary);
    }

    .btn-top-secondary {
        border-color: #60a5fa;
        color: #60a5fa;
        background-color: rgba(96, 165, 250, 0.1);
    }

    .btn-top-secondary:hover {
        background-color: #60a5fa;
        color: #0f3460;
    }

    .list-group {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .list-group-item {
        border: 1px solid var(--muted-border);
        border-radius: 8px;
        margin-bottom: 12px;
        background: var(--card-bg);
        padding: 16px;
        padding-right: 72px; /* espai per al menu absolut */
        transition: all 0.3s ease;
        position: relative; /* permetre que l'acció estigui posicionada a la dreta */
    }

    .list-group-item:hover {
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.3);
    }

    .header-actions {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        margin-bottom: 24px;
        position: relative; /* permetre posicionament absolut del menu */
    }

    .alert {
        border-radius: 8px;
        border: 1px solid var(--muted-border);
        background: rgba(0,0,0,0.02);
        color: var(--text-color);
    }

    .alert-success {
        background: rgba(34, 197, 94, 0.15);
        border-color: rgba(34, 197, 94, 0.5);
    }

    .alert-info {
        background: rgba(96, 165, 250, 0.15);
        border-color: rgba(96, 165, 250, 0.5);
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Botó flotant (FAB) */
    .fab-add {
        position: fixed;
        bottom: 32px;
        right: 32px;
        width: auto;
        padding: 14px 24px;
        border-radius: 999px;
        background: var(--btn-bg-primary);
        color: var(--btn-text-primary);
        font-weight: 700;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        text-decoration: none;
        font-size: 16px;
        cursor: pointer;
        z-index: 2000;
        transition: all 0.3s ease;
    }

    /* Smaller basket icon in the header title */
    .header-actions h1 .icon-basket svg { width: 22px; height: 22px; margin-right: 10px; }
    /* Smaller basket icon inside the FAB */
    .fab-add .icon-basket svg { width: 18px; height: 18px; margin-right: 8px; vertical-align: middle; }

    /* Make FAB basket icon yellow for product context */
    .fab-add .icon-basket, .fab-add .icon-basket svg { color: var(--accent-yellow) !important; fill: currentColor !important; }

    /* Ensure FAB + icon is transparent and use a black icon (scoped to this view) */
    .fab-add .btn-icon { background: transparent !important; color: #000 !important; margin-right: 8px; display:inline-flex; align-items:center; justify-content:center; }
    .fab-add .btn-icon svg { stroke: currentColor; fill: none; }

    /* FAB for product page: use primary blue background and white icon/text */
    .fab-add.btn-save {
        background: var(--btn-bg-primary) !important;
        color: var(--btn-text-primary) !important;
        border: none !important;
        box-shadow: 0 8px 28px rgba(37,99,235,0.12) !important;
    }
    .fab-add.btn-save .btn-icon { color: var(--btn-text-primary) !important; background: transparent !important; }

    /* Product icons should be accent yellow */
    .product-icon { color: var(--accent-yellow) !important; fill: currentColor !important; }

    .fab-add:hover {
        filter: brightness(0.95);
        color: var(--btn-text-primary);
        transform: translateY(-2px);
    }

    /* Menu desplegable per productes */
    .menu-btn-categoria {
        background: none;
        border: none;
        color: var(--icon-color);
        font-size: 20px;
        cursor: pointer;
        padding: 4px 8px;
        transition: all 0.2s ease;
        position: relative; /* permetre z-index */
        z-index: 10001; /* per sobre del nav fix */
        pointer-events: auto;
    }

    .menu-btn-categoria:hover {
        transform: scale(1.1);
        color: var(--icon-color);
        background: rgba(0,0,0,0.03);
    }

    .item-actions {
        position: absolute; /* fixar el botó a la dreta de l'item */
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        z-index: 10001; /* sobre el nav fixat */
        pointer-events: auto;
    }

    @media (max-width: 768px) {
        .list-group-item { padding-right: 56px; }
        .item-actions { right: 8px; }

        /* Mòbil: amagar botons inline */
        .inline-actions {
            display: none !important;
        }
    }

    /* Desktop: mostrar botons inline i amagar menú 3 punts */
    @media (min-width: 769px) {
        .menu-btn-categoria {
            display: none !important;
        }

        .item-actions {
            position: static;
            transform: none;
            display: flex;
            gap: 10px;
            margin-left: auto;
        }

        .list-group-item {
            padding-right: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .inline-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .inline-actions .btn {
            margin: 0;
            padding: 8px 16px;
            font-size: 14px;
        }

        /* Editar -> verd */
        .inline-actions .btn-edit {
            background: #22c55e !important;
            color: #ffffff !important;
            border: none !important;
        }
        .inline-actions .btn-edit:hover {
            background: #16a34a !important;
        }

        /* Eliminar -> fons pàgina i text vermell */
        .inline-actions .btn-delete {
            background: var(--bg-page) !important;
            color: #ef4444 !important;
            border: 1px solid var(--muted-border) !important;
        }
        .inline-actions .btn-delete:hover {
            background: rgba(15,23,36,0.03) !important;
            color: #ef4444 !important;
        }
    }

    .categoria-menu {
        position: fixed;
        background: var(--bg-page);
        border: 1px solid var(--muted-border);
        border-radius: 8px;
        min-width: 150px;
        max-width: calc(100vw - 32px);
        max-height: 70vh;
        z-index: 2147480000;
        display: none;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
        pointer-events: auto;
        overflow: auto;
        box-sizing: border-box;
    }

    .categoria-menu-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 2147479000;
        display: none;
    }

    .categoria-menu a,
    .categoria-menu button {
        display: block;
        width: calc(100% - 20px);
        padding: 10px 14px;
        text-align: left;
        border: none;
        background: var(--card-bg);
        color: var(--text-color);
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.2s ease;
        margin: 0 10px 8px 10px;
        border-radius: 6px;
        box-sizing: border-box;
    }

    .categoria-menu a:hover,
    .categoria-menu button:hover { background: rgba(15,23,36,0.04); }
</style>

<div class="container py-4">
    <div class="header-actions">
        <h1 class="page-title" style="margin-top: 0; display:flex; align-items:center; justify-content:flex-start;">
            <a href="{{ route('llistes.editar', $llista->id_llista_compra) }}" class="back-arrow">‹</a>
            <span class="icon-basket product-icon" aria-hidden="true">@include('components.icon-basket')</span> Productes
        </h1>
        <!-- Header menu removed as requested -->
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($productes->count())
        <ul class="list-group">
            @foreach($productes as $producte)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong style="font-size:20px; font-weight:600;">{{ $producte->nom_producte }}</strong>
                        <div class="product-meta">
                            @if(!empty($producte->categoria->nom_categoria))
                                <span class="badge badge-category">{{ $producte->categoria->nom_categoria }}</span>
                            @endif
                            @if(!empty($producte->etiqueta_producte))
                                <span class="badge badge-tag">{{ $producte->etiqueta_producte }}</span>
                            @endif
                        </div>
                    </div>
                    @if($potEditar)
                        <div class="item-actions">
                            <!-- Menú 3 punts per mòbil -->
                            <button class="menu-btn-categoria" onclick="toggleCategoriaMenu(event, 'menu-prod-{{ $producte->id_producte }}')">⋮</button>
                            <div id="menu-prod-{{ $producte->id_producte }}" class="categoria-menu">
                                <a href="{{ route('productes.edit', [$llista->id_llista_compra, $producte->id_producte]) }}">Editar</a>
                                <form action="{{ route('productes.destroy', [$llista->id_llista_compra, $producte->id_producte]) }}" method="POST" onsubmit="return confirm('Segur que vols eliminar aquest producte?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </div>

                            <!-- Botons inline per desktop -->
                            <div class="inline-actions">
                                <a href="{{ route('productes.edit', [$llista->id_llista_compra, $producte->id_producte]) }}" class="btn btn-edit">Editar</a>
                                <form action="{{ route('productes.destroy', [$llista->id_llista_compra, $producte->id_producte]) }}" method="POST" onsubmit="return confirm('Segur que vols eliminar aquest producte?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @else
            <div id="alert" class="alert alert-info text-center">
                No hi ha productes en aquesta llista.
            </div>
    @endif

    @if($potEditar)
        <a href="{{ route('productes.create', $llista->id_llista_compra) }}" class="fab-add btn-save"><span class="btn-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M12 5v14"/><path d="M5 12h14"/></svg></span> Afegir producte</a>
    @endif

</div>

<script>
    function toggleCategoriaMenu(event, menuId) {
        event.stopPropagation();
        const menu = document.getElementById(menuId);
        const overlay = document.getElementById('categoria-menu-overlay');
        const isOpen = menu.style.display === 'block';
        
        document.querySelectorAll('.categoria-menu').forEach(m => {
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
            
            const menuWidth = menu.offsetWidth || 150;
            const menuHeight = menu.offsetHeight || 100;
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
            
            overlay.style.display = 'block';
            overlay.onclick = function() {
                const phId = menuId + '-ph';
                const placeholder = document.getElementById(phId);
                if (placeholder) {
                    placeholder.parentNode.insertBefore(menu, placeholder);
                    placeholder.remove();
                }
                menu.style.display = 'none';
                overlay.style.display = 'none';
            };
        }
    }
    
    document.addEventListener('click', function() {
        document.querySelectorAll('.categoria-menu').forEach(m => m.style.display = 'none');
        const overlay = document.getElementById('categoria-menu-overlay');
        if (overlay) overlay.style.display = 'none';
    });
</script>
<div id="categoria-menu-overlay" class="categoria-menu-overlay"></div>
@endsection