@extends('layouts.admin')

@section('title', 'Canjes de Recompensas')

@section('content')
<div class="container-fluid px-0">

    {{-- Encabezado --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 fw-bold" style="color:var(--qomer-text);">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-cyan)" stroke-width="2" class="me-2" style="vertical-align:-4px"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
                Canjes de Recompensas
            </h1>
            <p class="small mb-0" style="color:var(--qomer-text-muted);">Control, validación y entrega de beneficios y cupones generados por los usuarios.</p>
        </div>
        <a href="{{ route('admin.reports.index', ['type' => 'redemptions']) }}"
           class="btn btn-sm px-3 py-2 fw-semibold"
           style="background:var(--qomer-surface-elevated);color:var(--qomer-cyan);border:1px solid rgba(6,182,212,.35);border-radius:10px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path d="M18 20V10"/><path d="M12 20V4"/><path d="M6 20v-6"/></svg>
            Ver en Reportes
        </a>
    </div>

    @if(session('success'))
        <div class="alert mb-4 p-3 rounded-3 d-flex align-items-center gap-3"
             style="background:rgba(0,199,129,.1);border:1px solid rgba(0,199,129,.35);color:var(--qomer-emerald);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            <span class="fw-semibold">{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="filter:invert(.6);"></button>
        </div>
    @endif

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card-stat p-3" style="border-left:3px solid var(--qomer-cyan);">
                <div class="text-xs fw-bold text-uppercase mb-1" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Total Canjes</div>
                <div class="h4 mb-0 fw-bold" style="color:var(--qomer-text);">{{ number_format($kpis['total'] ?? count($redemptions)) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-stat p-3" style="border-left:3px solid #f87171;">
                <div class="text-xs fw-bold text-uppercase mb-1" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Puntos Canjeados</div>
                <div class="h4 mb-0 fw-bold" style="color:#f87171;">{{ number_format($kpis['points'] ?? 0) }} <span class="fs-6">pts</span></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-stat p-3" style="border-left:3px solid var(--qomer-amber);">
                <div class="text-xs fw-bold text-uppercase mb-1" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Activos / Por Entregar</div>
                <div class="h4 mb-0 fw-bold" style="color:var(--qomer-amber);">{{ number_format($kpis['pending'] ?? 0) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card-stat p-3" style="border-left:3px solid var(--qomer-emerald);">
                <div class="text-xs fw-bold text-uppercase mb-1" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Entregados / Aprobados</div>
                <div class="h4 mb-0 fw-bold" style="color:var(--qomer-emerald);">{{ number_format($kpis['approved'] ?? 0) }}</div>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card-stat mb-4 p-0 overflow-hidden">
        <div class="px-4 py-3" style="border-bottom:1px solid var(--qomer-border);">
            <span class="small fw-semibold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.07em;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-cyan)" stroke-width="2" class="me-1"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                Filtros de Búsqueda
            </span>
        </div>
        <div class="p-4">
            <form action="{{ route('admin.redemptions.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Búsqueda rápida</label>
                    <div class="input-group">
                        <span class="input-group-text" style="background:var(--qomer-surface-elevated);border-color:var(--qomer-border);color:var(--qomer-text-muted);">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        </span>
                        <input type="text" name="search" class="form-control qomer-input"
                               placeholder="Código QOMER, usuario o bono..." value="{{ $search ?? '' }}">
                    </div>
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Fecha Desde</label>
                    <input type="date" name="date_from" class="form-control qomer-input" value="{{ $date_from ?? '' }}">
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Fecha Hasta</label>
                    <input type="date" name="date_to" class="form-control qomer-input" value="{{ $date_to ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Estado</label>
                    <select name="status" class="form-select qomer-input">
                        <option value="">Todos los estados</option>
                        <option value="PENDING"  {{ ($status ?? '') === 'PENDING'  ? 'selected' : '' }}>Activo / Por Entregar</option>
                        <option value="APPROVED" {{ ($status ?? '') === 'APPROVED' ? 'selected' : '' }}>Entregado / Aprobado</option>
                        <option value="REJECTED" {{ ($status ?? '') === 'REJECTED' ? 'selected' : '' }}>Rechazado</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-qomer flex-grow-1">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                        Filtrar
                    </button>
                    @if(!empty($search) || !empty($status) || !empty($date_from) || !empty($date_to))
                        <a href="{{ route('admin.redemptions.index') }}" class="btn"
                           style="background:var(--qomer-surface-elevated);color:var(--qomer-text-muted);border:1px solid var(--qomer-border);" title="Limpiar filtros">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla de Canjes --}}
    <div class="card-stat p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr style="background:var(--qomer-surface-elevated);border-bottom:1px solid var(--qomer-border);">
                        <th class="ps-4 py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Código de Cupón</th>
                        <th class="py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Usuario</th>
                        <th class="py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Bono / Recompensa</th>
                        <th class="py-3 text-xs fw-bold text-uppercase text-center" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Puntos Gastados</th>
                        <th class="py-3 text-xs fw-bold text-uppercase text-center" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Estado</th>
                        <th class="py-3 text-xs fw-bold text-uppercase" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Fecha Emisión</th>
                        <th class="py-3 text-xs fw-bold text-uppercase text-end pe-4" style="color:var(--qomer-text-muted);letter-spacing:.08em;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($redemptions as $redemption)
                    @php
                        $redId = $redemption['id'] ?? '';
                        $code = $redemption['redemptionCode'] ?? ($redemption['code'] ?? $redId);
                        $st = strtoupper((string)($redemption['status'] ?? 'PENDING'));
                        $isPending = in_array($st, ['PENDING', 'ACTIVO']);
                        $isApproved = in_array($st, ['APPROVED', 'CANJEADO', 'ENTREGADO']);
                        $isRejected = ($st === 'REJECTED');

                        $ts = $redemption['normalizedTimestamp'] ?? 0;
                        $redDate = $ts > 0 ? date('d/m/Y H:i', $ts) : 'N/A';
                    @endphp
                    <tr class="qomer-table-row" style="border-bottom:1px solid var(--qomer-border);">
                        {{-- Código del Cupón --}}
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <span class="badge me-2" style="background:rgba(0,199,129,.15);color:var(--qomer-emerald);font-family:monospace;font-size:0.9rem;padding:6px 10px;border:1px solid rgba(0,199,129,.3);">
                                    {{ $code }}
                                </span>
                            </div>
                            <div class="text-xs font-mono mt-1" style="color:var(--qomer-text-muted);">
                                ID: {{ \Illuminate\Support\Str::limit($redId, 12) }}
                            </div>
                        </td>

                        {{-- Usuario --}}
                        <td class="py-3">
                            @if(!empty($redemption['userName']) && $redemption['userName'] !== 'N/A')
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold text-white small">{{ $redemption['userName'] }}</span>
                                    @if(!empty($redemption['userEmail']))
                                        <span class="text-xs" style="color:var(--qomer-text-muted); font-size: 0.72rem;">{{ $redemption['userEmail'] }}</span>
                                    @elseif(!empty($redemption['userId']))
                                        <span class="font-mono text-xs" style="color:var(--qomer-text-muted); font-size: 0.72rem;">{{ \Illuminate\Support\Str::limit($redemption['userId'], 14) }}</span>
                                    @endif
                                </div>
                            @elseif(!empty($redemption['userId']) && $redemption['userId'] !== 'N/A')
                                <span class="small font-mono" style="color:var(--qomer-cyan);">{{ \Illuminate\Support\Str::limit($redemption['userId'], 16) }}</span>
                            @else
                                <span class="small" style="color:var(--qomer-text-muted);">N/A</span>
                            @endif
                        </td>

                        {{-- Bono / Recompensa --}}
                        <td class="py-3">
                            <span class="fw-semibold" style="color:var(--qomer-text);">
                                {{ $redemption['rewardName'] ?? 'Recompensa' }}
                            </span>
                        </td>

                        {{-- Puntos Gastados --}}
                        <td class="py-3 text-center">
                            <span class="fw-bold font-mono" style="color:#f87171;">
                                -{{ number_format((int)($redemption['ecoPoints'] ?? 0)) }} pts
                            </span>
                        </td>

                        {{-- Estado --}}
                        <td class="py-3 text-center">
                            @if($isPending)
                                <span class="badge-amber" style="padding:6px 10px;font-size:0.75rem;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    ACTIVO (POR ENTREGAR)
                                </span>
                            @elseif($isApproved)
                                <span class="badge-emerald" style="padding:6px 10px;font-size:0.75rem;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><polyline points="20 6 9 17 4 12"/></svg>
                                    ENTREGADO
                                </span>
                            @elseif($isRejected)
                                <span class="badge" style="background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.3);padding:6px 10px;font-size:0.75rem;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                    RECHAZADO
                                </span>
                            @else
                                <span class="badge" style="background:rgba(100,116,139,.15);color:#94a3b8;border:1px solid rgba(100,116,139,.3);padding:6px 10px;font-size:0.75rem;">
                                    {{ $st }}
                                </span>
                            @endif
                        </td>

                        {{-- Fecha --}}
                        <td class="py-3 small" style="color:var(--qomer-text-muted);">
                            {{ $redDate }}
                        </td>

                        {{-- Acciones --}}
                        <td class="py-3 text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                @if($isPending)
                                    <form action="{{ route('admin.redemptions.updateStatus', $redId) }}" method="POST"
                                          onsubmit="return confirm('¿Confirmas que ya entregaste el producto/beneficio de este cupón {{ $code }}?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="APPROVED">
                                        <button type="submit" class="btn btn-sm"
                                                style="background:rgba(0,199,129,.18);color:var(--qomer-emerald);border:1px solid rgba(0,199,129,.4);border-radius:8px;font-weight:600;"
                                                title="Marcar como producto/beneficio entregado">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1"><polyline points="20 6 9 17 4 12"/></svg>
                                            Entregar
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.redemptions.show', $redId) }}"
                                   class="btn btn-sm px-3"
                                   style="background:var(--qomer-surface-elevated);color:var(--qomer-text-muted);border:1px solid var(--qomer-border);border-radius:8px;"
                                   title="Ver detalles completos">
                                    Detalle
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-text-muted)" stroke-width="1" class="mb-3 d-block mx-auto opacity-50"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><path d="M12 22V7"/></svg>
                            <p style="color:var(--qomer-text-muted);">No se encontraron canjes con los filtros aplicados.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 d-flex justify-content-between align-items-center" style="border-top:1px solid var(--qomer-border);background:var(--qomer-surface-elevated);">
            <span class="small" style="color:var(--qomer-text-muted);">
                Total: <strong style="color:var(--qomer-text);">{{ count($redemptions) }}</strong> canje(s) registrado(s).
            </span>
        </div>
    </div>
</div>

<style>
.qomer-table-row { transition: background .18s; }
.qomer-table-row:hover { background: rgba(0,199,129,.04) !important; }
.qomer-table-row:last-child { border-bottom: none !important; }
</style>
@endsection
