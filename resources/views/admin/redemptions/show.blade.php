@extends('layouts.admin')

@section('title', 'Detalle de Canje')

@section('content')
<div class="container-fluid px-0">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold" style="color:var(--qomer-text);">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-cyan)" stroke-width="2" class="me-2" style="vertical-align:-4px"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
                Detalle del Canje de Bono
            </h1>
            <p class="small mb-0" style="color:var(--qomer-text-muted);">Información completa y validación de entrega del cupón al usuario.</p>
        </div>
        <a href="{{ route('admin.redemptions.index') }}" class="btn btn-sm px-3"
           style="background:var(--qomer-surface-elevated);color:var(--qomer-text-muted);border:1px solid var(--qomer-border);border-radius:10px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path d="m15 18-6-6 6-6"/></svg>
            Volver a Canjes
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

    @php
        $redId = $redemption['id'] ?? '';
        $code = $redemption['redemptionCode'] ?? ($redemption['code'] ?? $redId);
        $st = strtoupper((string)($redemption['status'] ?? 'PENDING'));
        $isPending = in_array($st, ['PENDING', 'ACTIVO']);
        $isApproved = in_array($st, ['APPROVED', 'CANJEADO', 'ENTREGADO']);
        $isRejected = ($st === 'REJECTED');

        $ts = $redemption['normalizedTimestamp'] ?? 0;
        $redDate = $ts > 0 ? date('d/m/Y H:i:s', $ts) : 'N/A';
    @endphp

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-stat p-0 overflow-hidden h-100">
                <div class="px-4 py-3 d-flex align-items-center justify-content-between" style="border-bottom:1px solid var(--qomer-border);background:var(--qomer-surface-elevated);">
                    <div class="d-flex align-items-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-cyan)" stroke-width="2" class="me-2"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><path d="M12 22V7"/></svg>
                        <span class="fw-semibold" style="color:var(--qomer-text);">Información del Cupón Digital</span>
                    </div>
                    <span class="badge" style="background:rgba(0,199,129,.15);color:var(--qomer-emerald);font-family:monospace;font-size:0.95rem;padding:6px 12px;border:1px solid rgba(0,199,129,.3);">
                        {{ $code }}
                    </span>
                </div>
                <div class="p-4">
                    <dl class="row mb-0 g-3">
                        <dt class="col-sm-4 py-2" style="color:var(--qomer-text-muted);">Código de Cupón</dt>
                        <dd class="col-sm-8 py-2 font-mono fw-bold fs-5" style="color:var(--qomer-emerald);">{{ $code }}</dd>

                        <dt class="col-sm-4 py-2" style="color:var(--qomer-text-muted);">Bono / Beneficio</dt>
                        <dd class="col-sm-8 py-2 fw-semibold fs-6" style="color:var(--qomer-text);">{{ $redemption['rewardName'] ?? 'N/A' }}</dd>

                        <dt class="col-sm-4 py-2" style="color:var(--qomer-text-muted);">EcoPoints Canjeados</dt>
                        <dd class="col-sm-8 py-2 fw-bold font-mono fs-5" style="color:#f87171;">-{{ number_format((int)($redemption['ecoPoints'] ?? 0)) }} pts</dd>

                        <dt class="col-sm-4 py-2" style="color:var(--qomer-text-muted);">Usuario</dt>
                        <dd class="col-sm-8 py-2">
                            @if(!empty($user))
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold text-white">{{ $user->name ?: 'Usuario' }}</span>
                                    @if(!empty($user->email))
                                        <span class="text-xs" style="color:var(--qomer-text-muted);font-size:0.8rem;">{{ $user->email }}</span>
                                    @endif
                                    <span class="font-mono text-xs" style="color:var(--qomer-cyan);font-size:0.75rem;">UID: {{ $user->uid }}</span>
                                </div>
                            @elseif(!empty($redemption['userId']) && $redemption['userId'] !== 'N/A')
                                <span class="font-mono small" style="color:var(--qomer-cyan);">{{ $redemption['userId'] }}</span>
                            @else
                                <span style="color:var(--qomer-text-muted);">N/A</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4 py-2" style="color:var(--qomer-text-muted);">ID Transacción / Canje</dt>
                        <dd class="col-sm-8 py-2 font-mono small" style="color:var(--qomer-text-muted);">{{ $redId }}</dd>

                        <dt class="col-sm-4 py-2" style="color:var(--qomer-text-muted);">Fecha y Hora de Emisión</dt>
                        <dd class="col-sm-8 py-2" style="color:var(--qomer-text);">{{ $redDate }}</dd>

                        <dt class="col-sm-4 py-2" style="color:var(--qomer-text-muted);">Estado Actual</dt>
                        <dd class="col-sm-8 py-2">
                            @if($isPending)
                                <span class="badge-amber" style="padding:6px 12px;font-size:0.85rem;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    ACTIVO (PENDIENTE DE ENTREGA)
                                </span>
                            @elseif($isApproved)
                                <span class="badge-emerald" style="padding:6px 12px;font-size:0.85rem;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><polyline points="20 6 9 17 4 12"/></svg>
                                    ENTREGADO / VALIDADO
                                </span>
                            @elseif($isRejected)
                                <span class="badge" style="background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.3);padding:6px 12px;font-size:0.85rem;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                    RECHAZADO
                                </span>
                            @else
                                <span class="badge" style="background:rgba(100,116,139,.15);color:#94a3b8;border:1px solid rgba(100,116,139,.3);padding:6px 12px;font-size:0.85rem;">
                                    {{ $st }}
                                </span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-stat p-0 overflow-hidden">
                <div class="px-4 py-3" style="border-bottom:1px solid var(--qomer-border);background:var(--qomer-surface-elevated);">
                    <span class="fw-semibold" style="color:var(--qomer-text);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--qomer-emerald)" stroke-width="2" class="me-2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
                        Validar Entrega del Producto / Beneficio
                    </span>
                </div>
                <div class="p-4">
                    <form action="{{ route('admin.redemptions.updateStatus', $redId) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="status" class="form-label small fw-semibold" style="color:var(--qomer-text-muted);">Acción / Estado del Canje</label>
                            <select name="status" id="status" class="form-select qomer-input" required>
                                <option value="PENDING"  {{ $isPending ? 'selected' : '' }}>ACTIVO (SIN ENTREGAR)</option>
                                <option value="APPROVED" {{ $isApproved ? 'selected' : '' }}>ENTREGADO (APROBADO)</option>
                                <option value="REJECTED" {{ $isRejected ? 'selected' : '' }}>RECHAZAR CANJE</option>
                            </select>
                            <div class="form-text mt-2 small" style="color:var(--qomer-text-muted);">
                                💡 Cuando el usuario presenta su código QR o código <strong>{{ $code }}</strong> en el mostrador o caja, cámbialo a <strong>ENTREGADO</strong> para completar el proceso.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-qomer w-100 py-2">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
                            Actualizar Estado
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
