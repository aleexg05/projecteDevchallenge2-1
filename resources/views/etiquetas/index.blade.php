@extends('layouts.app')

@section('títol', 'Gestionar etiquetes')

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
        margin-top:20px;
        border-radius: 6px;
        font-size: 15px;
        text-decoration: none;
        border: 1px solid var(--muted-border);
        background: var(--btn-bg-default);
        color: var(--btn-text-default);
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
        border-color: var(--grad-primary-2);
        color: var(--grad-primary-2);
        background-color: rgba(96, 165, 250, 0.1);
    }
    .btn-outline-secondary:hover {
        background-color: var(--grad-primary-2);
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
        border-color: var(--danger);
        color: var(--danger);
        background-color: rgba(239, 68, 68, 0.1);
    }
    .btn-outline-danger:hover {
        background-color: var(--danger);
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
        border-color: var(--grad-primary-2);
        color: var(--grad-primary-2);
        background-color: rgba(96, 165, 250, 0.1);
    }

    .btn-top-secondary:hover {
        background-color: var(--grad-primary-2);
        color: #0f3460;
    }

    .btn-main {
        border: none;
        background: linear-gradient(135deg, var(--grad-primary-1), var(--grad-primary-2));
        color: #1a0b2e;
        font-weight: 600;
    }
    .btn-main:hover {
        background: linear-gradient(135deg, var(--grad-alt-1), var(--grad-alt-2));
        color: var(--btn-text-primary);
    }

    #nomEtiqueta {
        margin: 0;
        padding: 0;
        color: var(--text-color);
        font-size: 18px;
        display: inline-block;
    }

    #botoEditar {
        margin-top: 10px;
    }

    .list-group {
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .list-group {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }

    @media (min-width: 769px) {
        .list-group {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .list-group-item {
        border: 1px solid var(--muted-border);
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 0;
        background: var(--card-bg);
        transition: all 0.18s ease;
    }

    #nomEtiqueta { font-size: 16px; line-height: 1.15; }

    .fab-create {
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
        color: var(--btn-text-primary);
        transform: translateY(-2px);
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

    .categoria-menu form button { width: calc(100% - 20px); padding: 10px 14px; text-align: left; color: var(--danger); margin: 0 10px 8px 10px; border-radius:6px; }

    .categoria-menu form button:hover { background: var(--danger-20); }

    .category-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
    }

    @media (max-width: 768px) {
        .fab-create {
            bottom: 16px;
            right: 16px;
            padding: 12px 16px;
            font-size: 14px;
        }
        
        .menu-btn-categoria {
            font-size: 30px !important;
            font-weight: bold !important;
            width: 48px !important;
            height: 48px !important;
            padding: 8px 12px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
    }

    .list-group-item:hover {
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.3);
        transform: translateX(5px);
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
        background: var(--card-bg);
    }

    h1 {
        color: var(--text-color) !important;
        text-align: left;
        margin-bottom: 30px;
        font-weight: 400; /* No bold */
        text-shadow: none;
        font-size: 28px !important;
        margin-top: 16px;
        display: flex !important;
        align-items: center;
        gap: 16px;
        visibility: visible !important;
        opacity: 1 !important;
    }

    .back-arrow {
        color: var(--grad-primary-1);
        text-decoration: none;
        font-size: 28px;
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
    }

    .etiquetas-container {
        padding-top: 64px;
        padding-bottom: 24px;
    }

    @media (max-width: 768px) {
        .etiquetas-container {
            padding-top: 80px;
            padding-bottom: 24px;
        }

        h1 {
            font-size: 34px;
            justify-content: flex-start;
            padding-left: 8px;
        }

        .back-arrow {
            font-size: 28px;
            margin-right: 8px;
        }

        .btn {
            width: 100% !important;
            margin-left: 0 !important;
            margin-bottom: 12px !important;
            padding: 12px 16px !important;
            font-size: 16px !important;
            border-radius: 12px !important;
        }

        #nomEtiqueta {
            font-size: 18px !important;
            margin-left: 0 !important;
            padding: 12px !important;
        }

        .list-group-item {
            padding: 12px !important;
        }

        .create-button {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .container {
            padding-top: 100px;
            padding-bottom: 40px;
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
            width: 100%;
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

    .category-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
    }

</style>

<div class="container py-4 etiquetas-container">
    @php
        $editUrl = isset($llista) ? route('llistes.editar', $llista->id_llista_compra) : '';
        $href = $editUrl ?: (isset($returnTo) && $returnTo ? $returnTo : route('llistes.index'));
    @endphp
    <h1 class="page-title mb-4" style="margin-top: 0;">
        <a href="{{ $href }}" class="back-arrow" data-edit-url="{{ $editUrl }}">‹</a>
        🏷️ Etiquetes
    </h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

   



    @if($potEditar)
        <a href="{{ route('etiquetas.create', ['return_to' => $returnTo, 'id_llista' => isset($llista) ? $llista->id_llista_compra : null]) }}" class="fab-create"><span class="btn-icon" aria-hidden="true">+</span> Crear etiqueta</a>
    @endif

    @if($etiquetas->count())
        <ul class="list-group">
            @foreach($etiquetas as $etiqueta)
                <li class="list-group-item">
                    <div class="category-header">
                        <strong id="nomEtiqueta">{{ $etiqueta->etiqueta_producte }}</strong>
                        @if($potEditar)
                            <div style="position: relative;">
                                <!-- Menú 3 punts per mòbil -->
                                <button class="menu-btn-categoria" onclick="toggleCategoriaMenu(event, 'menu-{{ $etiqueta->id_etiqueta }}')">⋮</button>
                                <div id="menu-{{ $etiqueta->id_etiqueta }}" class="categoria-menu">
                                    <a href="{{ route('etiquetas.editar', ['id_etiqueta' => $etiqueta->id_etiqueta, 'id_llista' => isset($llista) ? $llista->id_llista_compra : null, 'return_to' => $returnTo]) }}">Editar</a>
                                    <form action="{{ route('etiquetas.destroy', $etiqueta->id_etiqueta) }}" method="POST" onsubmit="return confirm('Segur que vols eliminar aquesta etiqueta?');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="id_llista" value="{{ isset($llista) ? $llista->id_llista_compra : '' }}">
                                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                </div>

                                <div class="inline-actions">
                                    <a href="{{ route('etiquetas.editar', ['id_etiqueta' => $etiqueta->id_etiqueta, 'id_llista' => isset($llista) ? $llista->id_llista_compra : null, 'return_to' => $returnTo]) }}" class="btn btn-edit">Editar</a>
                                    <form action="{{ route('etiquetas.destroy', $etiqueta->id_etiqueta) }}" method="POST" onsubmit="return confirm('Segur que vols eliminar aquesta etiqueta?');" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="id_llista" value="{{ isset($llista) ? $llista->id_llista_compra : '' }}">
                                        <button type="submit" class="btn btn-delete">Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <div class="alert alert-info text-center">
            @if($potEditar)
                No hi ha etiquetes creades. <a href="{{ route('etiquetas.create', ['return_to' => $returnTo, 'id_llista' => isset($llista) ? $llista->id_llista_compra : null]) }}" style="color: var(--grad-primary-1); text-decoration: underline;">Crea una nova etiqueta</a>.
            @else
                No hi ha etiquetes creades per aquesta llista.
            @endif
        </div>
    @endif

<!-- Fem un script per a controlar el menú de 3 punts en mòbil. -->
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
        const overlay = document.getElementById('categoria-menu-overlay');
        if (overlay) overlay.style.display = 'none';
    });
</script>
<div id="categoria-menu-overlay" class="categoria-menu-overlay"></div>
</div>
@endsection
