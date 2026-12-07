@extends('layouts.admin')

@section('title', 'Configuración del Sistema')

@section('content')
<div class="container-fluid px-0">

    {{-- Encabezado --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 fw-bold" style="color:var(--qomer-text);">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-emerald)" stroke-width="2" class="me-2" style="vertical-align:-4px"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/><path d="M20.66 2.34a16 16 0 0 1 0 19.32"/><path d="M3.34 2.34a16 16 0 0 0 0 19.32"/></svg>
                Configuración del Sistema
            </h1>
            <p class="small mb-0" style="color:var(--qomer-text-muted);">Ajustes generales, valores de compra/venta por kilo de materiales y gestión de productos de Q'omer Life.</p>
        </div>
    </div>

    {{-- Alertas de sesión --}}
    @if(session('success'))
        <div class="alert mb-4 p-3 rounded-3 d-flex align-items-center gap-3"
             style="background:rgba(0,199,129,.1);border:1px solid rgba(0,199,129,.35);color:var(--qomer-emerald);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            <span class="fw-semibold">{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="filter:invert(.6);"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert mb-4 p-3 rounded-3 d-flex align-items-center gap-3"
             style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.35);color:#f87171;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span class="fw-semibold">{{ session('error') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="filter:invert(.6);"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert mb-4 p-3 rounded-3"
             style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.35);color:#f87171;">
            <div class="fw-bold mb-1">Por favor verifica los siguientes errores:</div>
            <ul class="mb-0 small ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TARJETAS KPI: VISUALIZACIÓN EN TIEMPO REAL DE LOS VALORES ACTUALES POR KILO --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-stat p-3 position-relative overflow-hidden" style="border-left: 4px solid var(--qomer-emerald); background: var(--qomer-surface-elevated);">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Valor Actual Plástico PET</span>
                    <span class="badge-emerald" style="font-size:0.7rem;">Vigente</span>
                </div>
                <div class="d-flex align-items-baseline gap-2">
                    <span class="h2 mb-0 fw-bold font-mono" style="color:var(--qomer-emerald);">Bs {{ number_format((float)($settings['precioKiloPet'] ?? 3.00), 2) }}</span>
                    <span class="small fw-semibold" style="color:var(--qomer-text-muted);">/ kilogramo</span>
                </div>
                <div class="text-xs mt-2" style="color:var(--qomer-text-muted);">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Precio base aplicado a botellas y envases PET
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-stat p-3 position-relative overflow-hidden" style="border-left: 4px solid var(--qomer-cyan); background: var(--qomer-surface-elevated);">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Valor Actual Aluminio</span>
                    <span class="badge-cyan" style="font-size:0.7rem;">Vigente</span>
                </div>
                <div class="d-flex align-items-baseline gap-2">
                    <span class="h2 mb-0 fw-bold font-mono" style="color:var(--qomer-cyan);">Bs {{ number_format((float)($settings['precioKiloAluminio'] ?? 27.00), 2) }}</span>
                    <span class="small fw-semibold" style="color:var(--qomer-text-muted);">/ kilogramo</span>
                </div>
                <div class="text-xs mt-2" style="color:var(--qomer-text-muted);">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><circle cx="12" cy="12" r="10"/></svg>
                    Precio base aplicado a latas y envases de aluminio
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-stat p-3 position-relative overflow-hidden" style="border-left: 4px solid var(--qomer-amber); background: var(--qomer-surface-elevated);">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Factor de Conversión</span>
                    <span class="badge" style="background:rgba(245,158,11,.15);color:var(--qomer-amber);border:1px solid rgba(245,158,11,.3);font-size:0.7rem;">Equivalencia</span>
                </div>
                <div class="d-flex align-items-baseline gap-2">
                    <span class="h2 mb-0 fw-bold font-mono" style="color:var(--qomer-amber);">{{ number_format((float)($settings['factorConversion'] ?? 100), 0) }} pts</span>
                    <span class="small fw-semibold" style="color:var(--qomer-text-muted);">/ 1 Boliviano</span>
                </div>
                <div class="text-xs mt-2" style="color:var(--qomer-text-muted);">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    EcoPoints otorgados por cada Bs 1 de valor comercial
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- 1. APARTADO DE EDICIÓN: ACTUALIZAR VALORES DE VENTA POR KILO --}}
            <div class="card-stat p-0 overflow-hidden mb-4" style="border:1px solid rgba(0,199,129,.35);">
                <div class="px-4 py-3 d-flex justify-content-between align-items-center" style="border-bottom:1px solid var(--qomer-border);background:var(--qomer-surface-elevated);">
                    <span class="fw-semibold" style="color:var(--qomer-text);">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-emerald)" stroke-width="2" class="me-2"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><line x1="12" y1="6" x2="12" y2="18"/></svg>
                        Edición y Actualización de Valores de Venta por Kilo
                    </span>
                    <span class="badge" style="background:rgba(0,199,129,.15);color:var(--qomer-emerald);border:1px solid rgba(0,199,129,.3);">
                        Modificación en Tiempo Real
                    </span>
                </div>
                <div class="p-4">
                    <p class="small mb-4" style="color:var(--qomer-text-muted);">
                        Como administrador puedes modificar en cualquier momento los valores de compra y venta por kilo de los materiales reciclables.
                        Al hacer clic en el botón <strong>«Actualizar Valores de Venta por Kilo»</strong>, el sistema guardará los nuevos precios, actualizará los indicadores vigentes y recalculará automáticamente los EcoPoints de todos los productos configurados para las operaciones futuras.
                    </p>

                    <form action="{{ route('admin.settings.pricing') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label for="precioKiloPet" class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">
                                    Precio Plástico PET (Bs / kg)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:var(--qomer-surface-elevated);border-color:var(--qomer-border);color:var(--qomer-emerald);font-weight:bold;">Bs</span>
                                    <input type="number" step="0.01" min="0.01" class="form-control qomer-input font-mono fw-bold"
                                           id="precioKiloPet" name="precioKiloPet"
                                           value="{{ old('precioKiloPet', $settings['precioKiloPet'] ?? 3.00) }}" required>
                                </div>
                                <div class="form-text" style="color:var(--qomer-text-muted);font-size:0.75rem;">
                                    Precio oficial por kg de PET.
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="precioKiloAluminio" class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">
                                    Precio Aluminio / Lata (Bs / kg)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:var(--qomer-surface-elevated);border-color:var(--qomer-border);color:var(--qomer-cyan);font-weight:bold;">Bs</span>
                                    <input type="number" step="0.01" min="0.01" class="form-control qomer-input font-mono fw-bold"
                                           id="precioKiloAluminio" name="precioKiloAluminio"
                                           value="{{ old('precioKiloAluminio', $settings['precioKiloAluminio'] ?? 27.00) }}" required>
                                </div>
                                <div class="form-text" style="color:var(--qomer-text-muted);font-size:0.75rem;">
                                    Precio oficial por kg de aluminio.
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="factorConversion" class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">
                                    Factor de Conversión (Pts / Bs)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:var(--qomer-surface-elevated);border-color:var(--qomer-border);color:var(--qomer-amber);font-weight:bold;">★</span>
                                    <input type="number" step="1" min="1" class="form-control qomer-input font-mono fw-bold"
                                           id="factorConversion" name="factorConversion"
                                           value="{{ old('factorConversion', $settings['factorConversion'] ?? 100) }}" required>
                                </div>
                                <div class="form-text" style="color:var(--qomer-text-muted);font-size:0.75rem;">
                                    EcoPoints por cada Bs 1 comercial.
                                </div>
                            </div>
                        </div>

                        {{-- Metadata de última actualización --}}
                        <div class="p-3 rounded-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2"
                             style="background:var(--qomer-surface-elevated);border:1px solid var(--qomer-border);">
                            <div class="small" style="color:var(--qomer-text-muted);">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                Última actualización:
                                <strong class="text-white">{{ $settings['ultimaActualizacionPrecios'] ?? 'Valor inicial del sistema' }}</strong>
                            </div>
                            <div class="small" style="color:var(--qomer-text-muted);">
                                Administrador responsable:
                                <strong class="text-white">{{ $settings['adminResponsablePrecios'] ?? 'Administrador Q\'omer' }}</strong>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-qomer px-4 py-2 fw-semibold">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                Actualizar Valores de Venta por Kilo
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════════
                 PRECIOS ACTUALES POR KILO DE MATERIAL
                 Tarjeta de consulta y edición rápida de precios. Se ubica
                 justo antes de la tabla de Gestión de Productos según la
                 indicación del administrador.
                ═══════════════════════════════════════════════════════════════ --}}
            <div class="card-stat p-0 overflow-hidden mb-4" style="border:1px solid rgba(0,199,129,.30);">
                {{-- Cabecera --}}
                <div class="px-4 py-3 d-flex justify-content-between align-items-center"
                     style="border-bottom:1px solid var(--qomer-border);background:var(--qomer-surface-elevated);">
                    <span class="fw-bold text-uppercase" style="color:var(--qomer-text);letter-spacing:.05em;font-size:.93rem;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-emerald)" stroke-width="2" class="me-2" style="vertical-align:-3px"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><line x1="12" y1="6" x2="12" y2="18"/></svg>
                        Precios Actuales por Kilo de Material
                    </span>
                    {{-- Botón para abrir el formulario de edición --}}
                    <button type="button" class="btn btn-sm btn-qomer" id="btnEditarPrecios"
                            onclick="document.getElementById('formEditarPrecios').classList.toggle('d-none');this.classList.toggle('active')">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Editar precios
                    </button>
                </div>

                {{-- Vista de los precios actuales (siempre visible) --}}
                <div class="p-4">
                    <div class="row g-3">
                        {{-- Precio PET --}}
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100"
                                 style="background:var(--qomer-surface-elevated);border:1px solid rgba(0,199,129,.25);">
                                <div class="text-xs fw-bold text-uppercase mb-2" style="color:var(--qomer-text-muted);letter-spacing:.07em;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-emerald)" stroke-width="2" class="me-1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                    Plástico PET
                                </div>
                                <div class="d-flex align-items-baseline gap-2">
                                    <span class="fw-bold font-mono" style="color:var(--qomer-emerald);font-size:1.6rem;">
                                        Bs. {{ number_format((float)($settings['precioKiloPet'] ?? 3.00), 2) }}
                                    </span>
                                    <span class="small" style="color:var(--qomer-text-muted);">/ kilogramo</span>
                                </div>
                                <div class="text-xs mt-1" style="color:var(--qomer-text-muted);">Precio de compra hoy</div>
                            </div>
                        </div>
                        {{-- Precio Aluminio --}}
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100"
                                 style="background:var(--qomer-surface-elevated);border:1px solid rgba(6,182,212,.25);">
                                <div class="text-xs fw-bold text-uppercase mb-2" style="color:var(--qomer-text-muted);letter-spacing:.07em;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-cyan)" stroke-width="2" class="me-1"><circle cx="12" cy="12" r="10"/></svg>
                                    Aluminio / Lata
                                </div>
                                <div class="d-flex align-items-baseline gap-2">
                                    <span class="fw-bold font-mono" style="color:var(--qomer-cyan);font-size:1.6rem;">
                                        Bs. {{ number_format((float)($settings['precioKiloAluminio'] ?? 27.00), 2) }}
                                    </span>
                                    <span class="small" style="color:var(--qomer-text-muted);">/ kilogramo</span>
                                </div>
                                <div class="text-xs mt-1" style="color:var(--qomer-text-muted);">Precio de compra hoy</div>
                            </div>
                        </div>
                    </div>

                    {{-- Formulario de edición (oculto por defecto, se muestra al pulsar "Editar precios") --}}
                    <div id="formEditarPrecios" class="d-none mt-4">
                        <hr style="border-color:var(--qomer-border);margin-bottom:1.2rem;">
                        <form action="{{ route('admin.settings.pricing') }}" method="POST"
                              onsubmit="return validarPrecios()">
                            @csrf
                            @method('PUT')

                            <div class="row g-3 mb-3">
                                {{-- Campo PET --}}
                                <div class="col-md-4">
                                    <label for="precioKiloPet2" class="form-label small fw-semibold"
                                           style="color:var(--qomer-text-muted);">
                                        Precio Plástico PET (Bs / kg)
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"
                                              style="background:var(--qomer-surface-elevated);border-color:var(--qomer-border);color:var(--qomer-emerald);font-weight:bold;">Bs</span>
                                        <input type="number" step="0.01" min="0.01"
                                               class="form-control qomer-input font-mono fw-bold"
                                               id="precioKiloPet2" name="precioKiloPet"
                                               value="{{ old('precioKiloPet', $settings['precioKiloPet'] ?? 3.00) }}"
                                               required>
                                    </div>
                                </div>
                                {{-- Campo Aluminio --}}
                                <div class="col-md-4">
                                    <label for="precioKiloAluminio2" class="form-label small fw-semibold"
                                           style="color:var(--qomer-text-muted);">
                                        Precio Aluminio / Lata (Bs / kg)
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"
                                              style="background:var(--qomer-surface-elevated);border-color:var(--qomer-border);color:var(--qomer-cyan);font-weight:bold;">Bs</span>
                                        <input type="number" step="0.01" min="0.01"
                                               class="form-control qomer-input font-mono fw-bold"
                                               id="precioKiloAluminio2" name="precioKiloAluminio"
                                               value="{{ old('precioKiloAluminio', $settings['precioKiloAluminio'] ?? 27.00) }}"
                                               required>
                                    </div>
                                </div>
                                {{-- Factor de conversión (oculto: se mantiene el valor actual sin que el admin deba tocarlo aquí) --}}
                                <input type="hidden" name="factorConversion"
                                       value="{{ $settings['factorConversion'] ?? 100 }}">
                                {{-- Botón guardar --}}
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-qomer w-100 py-2 fw-semibold">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                        Guardar cambios
                                    </button>
                                </div>
                            </div>

                            <div class="text-xs" style="color:var(--qomer-text-muted);">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                Al guardar, los EcoPoints de todos los productos se recalcularán automáticamente con los nuevos precios.
                                Las transacciones y saldos históricos no se modificarán.
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- 2. GESTIÓN DE PRODUCTOS Y VALORACIÓN DE ECOPOINTS --}}
            @php
                $productosSinPeso = collect($productos)->filter(fn($item) => !isset($item['pesoGramos']) || (float)$item['pesoGramos'] <= 0)->count();
            @endphp
            <div class="card-stat p-0 overflow-hidden mb-4">
                <div class="px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-bottom:1px solid var(--qomer-border);background:var(--qomer-surface-elevated);">
                    <div>
                        <span class="fw-semibold" style="color:var(--qomer-text);">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-cyan)" stroke-width="2" class="me-2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M3 9h18"/></svg>
                            Gestión de Productos y Valoración de EcoPoints
                        </span>
                        <div class="text-xs mt-1" style="color:var(--qomer-text-muted);">
                            Los puntos se calculan automáticamente según el peso promedio del envase y los precios de PET/Aluminio.
                        </div>
                        @if($productosSinPeso > 0)
                            <div class="mt-2">
                                <span class="badge" style="background:rgba(245,158,11,.15);color:var(--qomer-amber);border:1px solid rgba(245,158,11,.35);font-size:0.75rem;">
                                    ⚠️ {{ $productosSinPeso }} producto(s) sin peso configurado — edita su peso en gramos para habilitar el cálculo automático
                                </span>
                            </div>
                        @endif
                    </div>
                    <button class="btn btn-sm btn-qomer" data-bs-toggle="modal" data-bs-target="#createProductModal">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Añadir Producto
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr style="background:var(--qomer-surface-elevated);border-bottom:1px solid var(--qomer-border);">
                                <th class="ps-4 py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Código</th>
                                <th class="py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Producto</th>
                                <th class="py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Material</th>
                                <th class="py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Presentación</th>
                                <th class="py-3 text-xs fw-bold text-uppercase text-center" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Peso (g)</th>
                                <th class="py-3 text-xs fw-bold text-uppercase text-center" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Valor (Bs)</th>
                                <th class="py-3 text-xs fw-bold text-uppercase text-center" style="color:var(--qomer-text-muted);letter-spacing:.08em;">EcoPoints</th>
                                <th class="py-3 text-xs fw-bold text-uppercase text-center" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Estado</th>
                                <th class="py-3 text-xs fw-bold text-uppercase text-end pe-4" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productos as $p)
                                @php
                                    $matRaw = strtoupper($p['material'] ?? '');
                                    $isPet = str_contains($matRaw, 'PET') || str_contains($matRaw, 'BOTELLA') || str_contains($matRaw, 'PLASTIC');
                                    $isAlum = str_contains($matRaw, 'ALUM') || str_contains($matRaw, 'LATA') || str_contains($matRaw, 'CAN');
                                    $hasWeight = isset($p['pesoGramos']) && (float)$p['pesoGramos'] > 0;
                                    $weightVal = $hasWeight ? (float)$p['pesoGramos'] : null;
                                    $comValue = isset($p['valorComercial']) ? (float)$p['valorComercial'] : null;
                                @endphp
                                <tr class="qomer-table-row" style="border-bottom:1px solid var(--qomer-border);">
                                    <td class="ps-4 py-3">
                                        <span class="font-mono small fw-semibold" style="color:var(--qomer-emerald);">{{ $p['codigoBarras'] ?? $p['id'] ?? 'N/A' }}</span>
                                    </td>
                                    <td class="py-3 fw-semibold text-white">
                                        {{ $p['nombre'] ?? 'N/A' }}
                                        @if(!$hasWeight)
                                            <div class="mt-1">
                                                <span class="badge" style="background:rgba(245,158,11,.15);color:var(--qomer-amber);border:1px solid rgba(245,158,11,.3);font-size:0.7rem;">
                                                    ⚠️ Requiere configurar peso
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        @if($isPet)
                                            <span class="badge-emerald">Plástico PET</span>
                                        @elseif($isAlum)
                                            <span class="badge-cyan">Aluminio</span>
                                        @else
                                            <span class="badge" style="background:rgba(100,116,139,.15);color:#94a3b8;border:1px solid rgba(100,116,139,.3);">{{ $p['material'] ?? 'N/A' }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 small" style="color:var(--qomer-text-muted);">{{ $p['presentacion'] ?? 'N/A' }}</td>
                                    <td class="py-3 text-center font-mono small">
                                        @if($hasWeight)
                                            <span class="text-white">{{ number_format($weightVal, 1) }} g</span>
                                        @else
                                            <span style="color:var(--qomer-text-muted);">--</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-center font-mono small">
                                        @if($comValue !== null)
                                            <span style="color:var(--qomer-emerald);">Bs {{ number_format($comValue, 3) }}</span>
                                        @else
                                            <span style="color:var(--qomer-text-muted);">--</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="fw-bold font-mono" style="color:var(--qomer-amber);font-size:1.05rem;">
                                            +{{ $p['ecoPoints'] ?? 0 }} pts
                                        </span>
                                        @if(!$hasWeight)
                                            <div class="text-xs" style="color:var(--qomer-text-muted);font-size:0.7rem;">(Manual)</div>
                                        @endif
                                    </td>
                                    <td class="py-3 text-center">
                                        @if(isset($p['activo']) && $p['activo'])
                                            <span class="badge-emerald">Activo</span>
                                        @else
                                            <span class="badge" style="background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.3);">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-end pe-4">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <button class="btn btn-sm" style="background:rgba(0,199,129,.12);color:var(--qomer-emerald);border:1px solid rgba(0,199,129,.3);border-radius:8px;"
                                                    data-bs-toggle="modal" data-bs-target="#editProductModal{{ $p['id'] }}" title="Editar">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </button>
                                            <form action="{{ route('admin.products.destroy', $p['id']) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,.12);color:#f87171;border:1px solid rgba(239,68,68,.3);border-radius:8px;" title="Eliminar">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Modal Editar Producto --}}
                                <div class="modal fade" id="editProductModal{{ $p['id'] }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('admin.products.update', $p['id']) }}" method="POST" class="w-100 product-calc-form" data-modal-id="{{ $p['id'] }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content" style="background:var(--qomer-surface);border:1px solid var(--qomer-border);border-radius:16px;">
                                                <div class="modal-header" style="border-bottom:1px solid var(--qomer-border);">
                                                    <h5 class="modal-title fw-semibold text-white">Editar Producto</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:invert(.6);"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Código de Barras</label>
                                                        <input type="text" class="form-control qomer-input font-mono" value="{{ $p['codigoBarras'] ?? $p['id'] }}" disabled>
                                                        <div class="form-text" style="color:var(--qomer-text-muted);font-size:0.75rem;">El código de barras es el identificador único y no puede cambiarse.</div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Nombre del Producto</label>
                                                        <input type="text" class="form-control qomer-input" name="nombre" value="{{ $p['nombre'] ?? '' }}" required>
                                                    </div>

                                                    <div class="row g-3 mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Material</label>
                                                            <select class="form-select qomer-input prod-material-select" name="material" required>
                                                                <option value="PET" {{ $isPet ? 'selected' : '' }}>Plástico PET</option>
                                                                <option value="ALUMINIO" {{ $isAlum ? 'selected' : '' }}>Aluminio / Lata</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Presentación</label>
                                                            <input type="text" class="form-control qomer-input" name="presentacion" list="presentacionesList" value="{{ $p['presentacion'] ?? '' }}" placeholder="Ej. 500 ml, 2 litros" required>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">
                                                            Peso Promedio del Envase (en Gramos)
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="number" step="0.1" min="0.1" class="form-control qomer-input font-mono fw-bold prod-weight-input"
                                                                   name="pesoGramos" value="{{ $p['pesoGramos'] ?? '' }}" placeholder="Ej. 24.5" required>
                                                            <span class="input-group-text" style="background:var(--qomer-surface-elevated);border-color:var(--qomer-border);color:var(--qomer-text-muted);">gramos</span>
                                                        </div>
                                                        <div class="form-text" style="color:var(--qomer-text-muted);font-size:0.75rem;">
                                                            Introduce el peso real o promedio del envase vacío.
                                                        </div>
                                                    </div>

                                                    {{-- Card de Cálculo en Vivo --}}
                                                    <div class="p-3 rounded-3 mb-3 prod-calc-preview" style="background:var(--qomer-surface-elevated);border:1px solid rgba(0,199,129,.25);">
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <span class="text-xs text-uppercase fw-semibold" style="color:var(--qomer-text-muted);">EcoPoints Calculados:</span>
                                                            <span class="fw-bold font-mono prod-calc-points" style="color:var(--qomer-amber);font-size:1.15rem;">
                                                                {{ $p['ecoPoints'] ?? 0 }} pts
                                                            </span>
                                                        </div>
                                                        <div class="small prod-calc-details" style="color:var(--qomer-text-muted);font-size:0.8rem;">
                                                            Valor comercial: <strong class="text-white prod-calc-val">Bs {{ number_format($comValue ?? 0, 4) }}</strong>
                                                        </div>
                                                    </div>

                                                    <div class="p-3 rounded-3" style="background:var(--qomer-surface-elevated);border:1px solid var(--qomer-border);">
                                                        <div class="form-check form-switch mb-0">
                                                            <input class="form-check-input" type="checkbox" name="activo" value="1"
                                                                   {{ (isset($p['activo']) && $p['activo']) ? 'checked' : '' }} style="cursor:pointer;">
                                                            <label class="form-check-label fw-semibold" style="color:var(--qomer-text);">Producto Activo para Reciclaje</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer" style="border-top:1px solid var(--qomer-border);">
                                                    <button type="button" class="btn px-4" data-bs-dismiss="modal"
                                                            style="background:var(--qomer-surface-elevated);color:var(--qomer-text-muted);border:1px solid var(--qomer-border);border-radius:10px;">Cancelar</button>
                                                    <button type="submit" class="btn btn-qomer px-4">Guardar Cambios</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-text-muted)" stroke-width="1" class="mb-3 d-block mx-auto opacity-50"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M3 9h18"/></svg>
                                        <p style="color:var(--qomer-text-muted);">No hay productos registrados en el catálogo.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 3. HISTORIAL DE ACTUALIZACIONES DE PRECIOS --}}
            <div class="card-stat p-0 overflow-hidden mb-4">
                <div class="px-4 py-3" style="border-bottom:1px solid var(--qomer-border);background:var(--qomer-surface-elevated);">
                    <span class="fw-semibold" style="color:var(--qomer-text);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-amber)" stroke-width="2" class="me-2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
                        Historial de Actualizaciones de Precios
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr style="background:var(--qomer-surface-elevated);border-bottom:1px solid var(--qomer-border);">
                                <th class="ps-4 py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Material / Parámetro</th>
                                <th class="py-3 text-xs fw-bold text-uppercase text-center" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Precio Anterior</th>
                                <th class="py-3 text-xs fw-bold text-uppercase text-center" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Precio Nuevo</th>
                                <th class="py-3 text-xs fw-bold text-uppercase text-center" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Unidad</th>
                                <th class="py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Fecha y Hora</th>
                                <th class="py-3 text-xs fw-bold text-uppercase pe-4" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Responsable</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($historialPrecios as $h)
                                <tr class="qomer-table-row" style="border-bottom:1px solid var(--qomer-border);">
                                    <td class="ps-4 py-3">
                                        @if(($h['material'] ?? '') === 'PET')
                                            <span class="badge-emerald">Plástico PET</span>
                                        @elseif(($h['material'] ?? '') === 'ALUMINIO')
                                            <span class="badge-cyan">Aluminio</span>
                                        @else
                                            <span class="badge" style="background:rgba(245,158,11,.15);color:var(--qomer-amber);border:1px solid rgba(245,158,11,.3);">Factor Conversión</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-center font-mono small text-muted">
                                        {{ number_format((float)($h['precioAnterior'] ?? 0), 2) }}
                                    </td>
                                    <td class="py-3 text-center font-mono small fw-bold text-white">
                                        {{ number_format((float)($h['precioNuevo'] ?? 0), 2) }}
                                    </td>
                                    <td class="py-3 text-center small" style="color:var(--qomer-text-muted);">
                                        {{ $h['unidad'] ?? 'Bs/kg' }}
                                    </td>
                                    <td class="py-3 small text-white">
                                        {{ $h['createdAt'] ?? 'N/A' }}
                                    </td>
                                    <td class="py-3 pe-4 small" style="color:var(--qomer-text-muted);">
                                        {{ $h['adminResponsable'] ?? 'Administrador' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 small" style="color:var(--qomer-text-muted);">
                                        No hay cambios registrados en el historial de precios aún.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 4. PARÁMETROS GENERALES --}}
            <div class="card-stat p-0 overflow-hidden mb-4">
                <div class="px-4 py-3" style="border-bottom:1px solid var(--qomer-border);background:var(--qomer-surface-elevated);">
                    <span class="fw-semibold" style="color:var(--qomer-text);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-emerald)" stroke-width="2" class="me-2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Parámetros Generales del Sistema
                    </span>
                </div>
                <div class="p-4">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="maxDailyTransactions" class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">
                                    Máximo Transacciones Diarias por Usuario
                                </label>
                                <input type="number" class="form-control qomer-input font-mono" id="maxDailyTransactions"
                                       name="maxDailyTransactions"
                                       value="{{ old('maxDailyTransactions', $settings['maxDailyTransactions'] ?? 50) }}"
                                       required>
                                <div class="form-text" style="color:var(--qomer-text-muted);font-size:0.75rem;">
                                    Límite de veces que un usuario puede reciclar en un día para prevenir fraude.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="systemName" class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">
                                    Nombre del Sistema
                                </label>
                                <input type="text" class="form-control qomer-input" id="systemName"
                                       name="systemName"
                                       value="{{ old('systemName', $settings['systemName'] ?? 'Q\'omer Life') }}"
                                       required>
                            </div>
                        </div>

                        <div class="mb-4 p-3 rounded-3" style="background:var(--qomer-surface-elevated);border:1px solid var(--qomer-border);">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fw-semibold mb-1" style="color:var(--qomer-text);">Sistema Activo (Permitir operaciones)</div>
                                    <div class="small" style="color:var(--qomer-text-muted);">
                                        Al desactivar, los usuarios no podrán realizar reciclajes ni canjes. Se mostrará modo mantenimiento en la app.
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="systemActive"
                                               name="systemActive" value="1" role="switch"
                                               {{ old('systemActive', $settings['systemActive'] ?? true) ? 'checked' : '' }}
                                               style="width:3rem;height:1.5rem;cursor:pointer;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-qomer px-4 py-2">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                Guardar Parámetros Generales
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        {{-- Panel Lateral de Explicación y Fórmulas --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 mb-4" style="background:linear-gradient(135deg,rgba(0,199,129,.12),rgba(6,182,212,.08));border:1px solid rgba(0,199,129,.3);">
                <div class="d-flex align-items-start gap-3">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-emerald)" stroke-width="2" class="flex-shrink-0 mt-1"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    <div>
                        <div class="fw-bold mb-2" style="color:var(--qomer-emerald);">Fórmula Oficial de EcoPoints</div>
                        <p class="small mb-2" style="color:var(--qomer-text-muted);">
                            La asignación de puntos se realiza de acuerdo a la valoración económica real del mercado de reciclaje:
                        </p>
                        <div class="p-3 rounded-2 mb-3 font-mono text-xs" style="background:rgba(0,0,0,.3);border:1px solid rgba(0,199,129,.2);color:#a7f3d0;">
                            <strong>1. Valor Comercial:</strong><br>
                            Valor (Bs) = (Peso / 1000) × Precio/kg<br><br>
                            <strong>2. EcoPoints Otorgados:</strong><br>
                            EcoPoints = round(Valor × Factor)
                        </div>
                        <p class="small mb-0" style="color:var(--qomer-text-muted);">
                            <strong>Ejemplo:</strong> Botella PET 3L (73g) a Bs 3,00/kg con factor 100 da <strong>22 EcoPoints</strong>.
                        </p>
                    </div>
                </div>
            </div>

            <div class="card-stat p-4 mb-4">
                <h6 class="fw-semibold mb-3 text-white">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-cyan)" stroke-width="2" class="me-2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Pesos Promedio de Referencia
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm mb-0 small" style="color:var(--qomer-text-muted);">
                        <thead>
                            <tr style="border-bottom:1px solid var(--qomer-border);">
                                <th>Presentación</th>
                                <th>Material</th>
                                <th class="text-end">Peso Aprox.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>350 ml / 440 ml</td>
                                <td>Aluminio</td>
                                <td class="text-end font-mono text-white">14 - 15 g</td>
                            </tr>
                            <tr>
                                <td>500 ml / 600 ml</td>
                                <td>PET</td>
                                <td class="text-end font-mono text-white">18 - 22 g</td>
                            </tr>
                            <tr>
                                <td>1.5 litros / 2L</td>
                                <td>PET</td>
                                <td class="text-end font-mono text-white">40 - 50 g</td>
                            </tr>
                            <tr>
                                <td>2.5 litros / 3L</td>
                                <td>PET</td>
                                <td class="text-end font-mono text-white">65 - 75 g</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="form-text mt-2" style="color:var(--qomer-text-muted);font-size:0.75rem;">
                    Estos valores son configurables individualmente para cada producto en el catálogo.
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CREAR PRODUCTO --}}
<div class="modal fade" id="createProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.products.store') }}" method="POST" class="w-100 product-calc-form" data-modal-id="new">
            @csrf
            <div class="modal-content" style="background:var(--qomer-surface);border:1px solid var(--qomer-border);border-radius:16px;">
                <div class="modal-header" style="border-bottom:1px solid var(--qomer-border);">
                    <h5 class="modal-title fw-semibold text-white">Añadir Nuevo Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:invert(.6);"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Código de Barras (Único)</label>
                        <input type="text" class="form-control qomer-input font-mono" name="codigoBarras" placeholder="Ej. 7771234567890" required>
                        <div class="form-text" style="color:var(--qomer-text-muted);font-size:0.75rem;">Código numérico que será detectado por el lector láser del cajero.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Nombre del Producto</label>
                        <input type="text" class="form-control qomer-input" name="nombre" placeholder="Ej. Coca-Cola Original 500 ml" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Material</label>
                            <select class="form-select qomer-input prod-material-select" name="material" required>
                                <option value="PET" selected>Plástico PET</option>
                                <option value="ALUMINIO">Aluminio / Lata</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Presentación</label>
                            <input type="text" class="form-control qomer-input" name="presentacion" list="presentacionesList" placeholder="Ej. 500 ml, 2 litros" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">
                            Peso Promedio del Envase (en Gramos)
                        </label>
                        <div class="input-group">
                            <input type="number" step="0.1" min="0.1" class="form-control qomer-input font-mono fw-bold prod-weight-input"
                                   name="pesoGramos" placeholder="Ej. 20.0" required>
                            <span class="input-group-text" style="background:var(--qomer-surface-elevated);border-color:var(--qomer-border);color:var(--qomer-text-muted);">gramos</span>
                        </div>
                        <div class="form-text" style="color:var(--qomer-text-muted);font-size:0.75rem;">
                            Los EcoPoints se calcularán automáticamente en base a este peso.
                        </div>
                    </div>

                    {{-- Card de Cálculo en Vivo --}}
                    <div class="p-3 rounded-3 mb-3 prod-calc-preview" style="background:var(--qomer-surface-elevated);border:1px solid rgba(0,199,129,.25);">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-xs text-uppercase fw-semibold" style="color:var(--qomer-text-muted);">EcoPoints Calculados:</span>
                            <span class="fw-bold font-mono prod-calc-points" style="color:var(--qomer-amber);font-size:1.15rem;">
                                0 pts
                            </span>
                        </div>
                        <div class="small prod-calc-details" style="color:var(--qomer-text-muted);font-size:0.8rem;">
                            Valor comercial: <strong class="text-white prod-calc-val">Bs 0.0000</strong>
                        </div>
                    </div>

                    <div class="p-3 rounded-3" style="background:var(--qomer-surface-elevated);border:1px solid var(--qomer-border);">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="activo" value="1" checked style="cursor:pointer;">
                            <label class="form-check-label fw-semibold" style="color:var(--qomer-text);">Producto Activo para Reciclaje</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--qomer-border);">
                    <button type="button" class="btn px-4" data-bs-dismiss="modal"
                            style="background:var(--qomer-surface-elevated);color:var(--qomer-text-muted);border:1px solid var(--qomer-border);border-radius:10px;">Cancelar</button>
                    <button type="submit" class="btn btn-qomer px-4">Guardar Producto</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Lista de sugerencias de presentaciones --}}
<datalist id="presentacionesList">
    <option value="350 ml">
    <option value="440 ml">
    <option value="470 ml">
    <option value="500 ml">
    <option value="600 ml">
    <option value="1 litro">
    <option value="1.5 litros">
    <option value="2 litros">
    <option value="2.5 litros">
    <option value="3 litros">
</datalist>

{{-- SCRIPT DE CÁLCULO EN TIEMPO REAL --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const precioPet = parseFloat("{{ $settings['precioKiloPet'] ?? 3.00 }}") || 3.00;
    const precioAlum = parseFloat("{{ $settings['precioKiloAluminio'] ?? 27.00 }}") || 27.00;
    const factorConversion = parseFloat("{{ $settings['factorConversion'] ?? 100 }}") || 100;

    function recalculateModal(form) {
        const matSelect = form.querySelector('.prod-material-select');
        const weightInput = form.querySelector('.prod-weight-input');
        const pointsSpan = form.querySelector('.prod-calc-points');
        const valSpan = form.querySelector('.prod-calc-val');

        if (!matSelect || !weightInput || !pointsSpan || !valSpan) return;

        const mat = matSelect.value.toUpperCase();
        const weight = parseFloat(weightInput.value) || 0;

        let pricePerKg = 0;
        if (mat.includes('PET') || mat.includes('BOTELLA') || mat.includes('PLASTIC')) {
            pricePerKg = precioPet;
        } else if (mat.includes('ALUM') || mat.includes('LATA') || mat.includes('CAN')) {
            pricePerKg = precioAlum;
        }

        const commercialValue = weight > 0 && pricePerKg > 0 ? (weight / 1000.0) * pricePerKg : 0;
        const ecoPoints = Math.round(commercialValue * factorConversion);

        pointsSpan.textContent = `+${ecoPoints} pts`;
        valSpan.textContent = `Bs ${commercialValue.toFixed(4)} (a Bs ${pricePerKg.toFixed(2)}/kg)`;
    }

    document.querySelectorAll('.product-calc-form').forEach(form => {
        const matSelect = form.querySelector('.prod-material-select');
        const weightInput = form.querySelector('.prod-weight-input');

        if (matSelect) {
            matSelect.addEventListener('change', () => recalculateModal(form));
        }
        if (weightInput) {
            weightInput.addEventListener('input', () => recalculateModal(form));
        }

        // Trigger initial calculation
        recalculateModal(form);
    });
});

// ── Validación del formulario de Precios por Kilo ──────────────────────────
function validarPrecios() {
    const pet = parseFloat(document.getElementById('precioKiloPet2').value);
    const alu = parseFloat(document.getElementById('precioKiloAluminio2').value);
    if (isNaN(pet) || pet <= 0) {
        alert('El precio del kilo de PET debe ser un número mayor a 0.');
        document.getElementById('precioKiloPet2').focus();
        return false;
    }
    if (isNaN(alu) || alu <= 0) {
        alert('El precio del kilo de Aluminio debe ser un número mayor a 0.');
        document.getElementById('precioKiloAluminio2').focus();
        return false;
    }
    return true;
}
</script>
@endsection
