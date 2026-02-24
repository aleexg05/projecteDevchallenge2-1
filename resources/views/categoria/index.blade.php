@extends('layouts.app')

@section('títol', 'Gestionar categories')

@section('content')
<style>

    * {
        color: var(--text-color);
    }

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
        background-color: var(--btn-bg-default);
        color: var(--btn-text-default);
        transition: all 0.2s ease;
        display: inline-block;
        margin-left: 20px;
        margin-bottom: 20px;
    }

    .btn:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .btn-outline-primary {
        border-color: #a78bfa;
        color: #a78bfa;
        background-color: rgba(167, 139, 250, 0.1);
    }
    .btn-outline-primary:hover {
        background-color: #a78bfa;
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

    .btn-main {
        border: none;
        background: linear-gradient(135deg, #a78bfa, #60a5fa);
        color: #1a0b2e;
        font-weight: 600;
    }
    .btn-main:hover {
        background: linear-gradient(135deg, #8b5cf6, #3b82f6);
        color: var(--btn-text-primary);
    }

    #nomCategoria {
        margin-left: 20px;
        margin-bottom: 8px; /* reduced bottom spacing inside category card */
        color: var(--text-color);
        font-size: 18px;
    }

    #botoEditar {
        margin-top: 10px;
    }

    .list-group-item {
        border: 1px solid var(--muted-border);
        border-radius: 8px;
        background: var(--card-bg);
        transition: all 0.3s ease;
        padding: 12px 16px;
        margin-bottom: 12px;
    }

    .list-group-item:hover {
        background: var(--card-bg);
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.08);
        transform: translateX(5px);
    }

    .category-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    @media (min-width: 769px) {
        .category-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .alert {
        border-radius: 8px;
        border: 1px solid var(--muted-border);
        background: rgba(0,0,0,0.03);
        color: var(--text-color);
    }

    .alert-success {
        border-color: rgba(34, 197, 94, 0.5);
        background: rgba(34, 197, 94, 0.15);
    }

    .alert-info {
        border-color: rgba(96, 165, 250, 0.5);
        background: rgba(96, 165, 250, 0.15);
    }

    h1 {
        color: var(--text-color) !important;
        text-align: left;
        margin-bottom: 30px;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.05);
        font-size: 28px !important;
        margin-top: 16px;
        display: flex !important;
        align-items: center;
        gap: 16px;
        visibility: visible !important;
        opacity: 1 !important;
    }

    .min-h-screen {
        min-height: auto !important;
    }

    .back-arrow {
        color: #a78bfa;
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

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding-left: 24px;
        padding-right: 24px;
    }

    /* Add small horizontal padding to the grid so items don't touch the viewport edges */
    .category-grid {
        padding-left: 8px;
        padding-right: 8px;
    }

    /* Ensure the page title and its icon have consistent spacing from the edges */
    .page-title {
        padding-left: 16px;
        padding-right: 16px;
    }
    .page-title .icon-basket { margin-right: 8px; }

    .header-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        position: relative;
    }

    .create-button {
        display: none !important;
    }

    .fab-create {
        position: fixed;
        bottom: 32px;
        right: 32px;
        width: auto;
        padding: 14px 24px;
        border-radius: 999px;
        background: var(--btn-bg-primary); /* primary blue */
        color: var(--btn-text-primary); /* white */
        font-weight: 700;
        border: none;
        box-shadow: 0 10px 30px rgba(37,99,235,0.12);
        text-decoration: none;
        font-size: 16px;
        cursor: pointer;
        z-index: 2000;
        transition: all 0.3s ease;
    }

    .fab-create .btn-icon { color: var(--btn-text-primary) !important; background: transparent !important; }

    .fab-create:hover {
        filter: brightness(0.95);
        transform: translateY(-2px);
        color: var(--btn-text-primary);
    }

    .category-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
    }

    /* Centering and spacing adjustments to match product/tag pages */
    .categories-container {
        padding-top: 64px;
        padding-bottom: 24px;
    }

    @media (max-width: 768px) {
        .categories-container {
            padding-top: 80px;
            padding-bottom: 40px;
        }

        h1 {
            font-size: 34px;
            justify-content: flex-start;
            padding-left: 8px;
        }
    }

    /* Make the grid use the full container width so cards stretch more */
    .category-grid {
        width: 100%;
        max-width: none;
        margin: 0;
        padding-left: 8px;
        padding-right: 8px;
        gap: 20px;
    }

    .menu-btn-categoria {
        background: none;
        border: none;
        color: var(--icon-color);
        font-size: 20px;
        cursor: pointer;
        padding: 4px 8px;
        transition: all 0.2s ease;
    }

    .menu-btn-categoria:hover {
        transform: scale(1.1);
        color: var(--icon-color);
        background: rgba(0,0,0,0.03);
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

    .categoria-menu form button { width: calc(100% - 20px); padding: 10px 14px; text-align: left; color: #ef4444; margin: 0 10px 8px 10px; border-radius:6px; }

    .categoria-menu form button:hover { background: rgba(239, 68, 68, 0.2); }

    @media (max-width: 768px) {
        .fab-create {
            bottom: 16px;
            right: 16px;
            padding: 12px 16px;
            font-size: 14px;
        }

        .inline-actions {
            display: none !important;
        }
    }

    @media (min-width: 769px) {
        .menu-btn-categoria {
            display: none !important;
        }

        .category-header {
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

        .inline-actions .btn-edit {
            background: #22c55e !important;
            color: #ffffff !important;
            border: none !important;
        }
        .inline-actions .btn-edit:hover {
            background: #16a34a !important;
        }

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
</style>

<div class="container categories-container" style="padding-top: 80px; padding-bottom: 0;">
    <div class="header-actions">
        <h1 class="page-title" style="margin-top: 0; display:flex; align-items:center; justify-content:flex-start;">
            <a href="{{ route('llistes.editar', $llista->id_llista_compra) }}" class="back-arrow">‹</a>
            📋 Categories
        </h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

   

    <!-- Categories -->
    @if($categories->count())
        <div class="category-grid">
            @foreach($categories as $categoria)
                <div class="list-group-item">
                    <div class="category-header">
                        <strong id="nomCategoria">{{ $categoria->nom_categoria }}</strong>
                        @if($potEditar)
                            <div style="position: relative;">
                                <!-- Menú 3 punts per mòbil -->
                                <button class="menu-btn-categoria" onclick="toggleCategoriaMenu(event, 'menu-{{ $categoria->id_categoria }}')">⋮</button>
                                <div id="menu-{{ $categoria->id_categoria }}" class="categoria-menu">
                                    <a href="{{ route('categories.editar', $categoria->id_categoria) }}">Editar</a>
                                    <form action="{{ route('categories.eliminar', $categoria->id_categoria) }}" method="POST" onsubmit="return confirm('Segur que vols eliminar aquesta categoria?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                </div>

                                <div class="inline-actions">
                                    <a href="{{ route('categories.editar', $categoria->id_categoria) }}" class="btn btn-edit">Editar</a>
                                    <form action="{{ route('categories.eliminar', $categoria->id_categoria) }}" method="POST" onsubmit="return confirm('Segur que vols eliminar aquesta categoria?');" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info text-center">
            @if($potEditar)
                No hi ha categories creades per aquesta llista. <a href="{{ route('categories.create', $llista->id_llista_compra) }}" style="color: var(--grad-primary-1); text-decoration: underline;">Crea una nova categoria</a>.
            @else
                No hi ha categories creades per aquesta llista.
            @endif
        </div>
    @endif

    @if($potEditar)
        <a href="{{ route('categories.create', $llista->id_llista_compra) }}" class="fab-create"><span class="btn-icon" aria-hidden="true">+</span> Crear categoria</a>
    @endif
</div>

<script>
    // Fem un script per a controlar el menú de 3 punts en mòbil.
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
        overlay.style.display = 'none';
        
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
        document.getElementById('categoria-menu-overlay').style.display = 'none';
    });
</script>
<div id="categoria-menu-overlay" class="categoria-menu-overlay"></div>