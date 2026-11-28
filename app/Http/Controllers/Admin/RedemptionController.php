<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Contracts\RedemptionRepositoryInterface;
use App\Repositories\Contracts\AuditLogRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Log;

class RedemptionController extends Controller
{
    public function __construct(
        private readonly RedemptionRepositoryInterface $redemptionRepository,
        private readonly AuditLogRepositoryInterface $auditLogRepository,
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    private function getUserMap(): array
    {
        $map = [];
        try {
            foreach ($this->userRepository->all() as $u) {
                $name = trim($u->name ?? '');
                $email = trim($u->email ?? '');
                if ($name === '' && $email !== '') {
                    $name = explode('@', $email)[0];
                }
                $map[$u->uid] = [
                    'name'  => $name !== '' ? $name : 'Usuario',
                    'email' => $email,
                ];
            }
        } catch (\Throwable $e) {
            Log::warning('Error loading user map in RedemptionController: ' . $e->getMessage());
        }
        return $map;
    }

    public function index(Request $request)
    {
        $redemptions = [];
        $search = trim((string)$request->query('search', ''));
        $status = strtoupper(trim((string)$request->query('status', '')));
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        try {
            $userMap = $this->getUserMap();
            $all = $this->redemptionRepository->all();

            // Normalizar datos de cada canje (compatibilidad con Android y web)
            $normalized = array_map(function ($r) use ($userMap) {
                $rawTs = $r['timestamp'] ?? ($r['createdAt'] ?? null);
                $ts = $this->extractTimestamp($rawTs);

                $r['normalizedTimestamp'] = $ts;
                $r['rewardName'] = $r['incentiveTitle'] ?? ($r['rewardName'] ?? ($r['incentiveId'] ?? ($r['rewardId'] ?? 'Recompensa')));
                $r['ecoPoints'] = (int)($r['pointsSpent'] ?? ($r['ecoPoints'] ?? ($r['pointsCost'] ?? 0)));
                $r['redemptionCode'] = $r['redemptionCode'] ?? ($r['code'] ?? ($r['id'] ?? 'N/A'));
                
                $st = strtoupper(trim((string)($r['status'] ?? 'PENDING')));
                $r['rawStatus'] = $r['status'] ?? 'PENDING';
                $r['status'] = $st;

                $uid = $r['userId'] ?? null;
                if ($uid && isset($userMap[$uid])) {
                    $r['userName']  = $userMap[$uid]['name'];
                    $r['userEmail'] = $userMap[$uid]['email'];
                } else {
                    $r['userName']  = $uid ? 'Usuario (' . substr($uid, 0, 8) . '...)' : 'N/A';
                    $r['userEmail'] = '';
                }

                return $r;
            }, $all);

            // Filtro por búsqueda rápida
            if ($search !== '') {
                $searchLower = strtolower($search);
                $normalized = array_filter($normalized, function ($r) use ($searchLower) {
                    return str_contains(strtolower($r['id'] ?? ''), $searchLower)
                        || str_contains(strtolower($r['userId'] ?? ''), $searchLower)
                        || str_contains(strtolower($r['userName'] ?? ''), $searchLower)
                        || str_contains(strtolower($r['userEmail'] ?? ''), $searchLower)
                        || str_contains(strtolower($r['redemptionCode'] ?? ''), $searchLower)
                        || str_contains(strtolower($r['rewardName'] ?? ''), $searchLower);
                });
            }

            // Filtro por estado
            if ($status !== '') {
                $normalized = array_filter($normalized, function ($r) use ($status) {
                    $st = $r['status'];
                    if ($status === 'PENDING') {
                        return in_array($st, ['PENDING', 'ACTIVO']);
                    }
                    if ($status === 'APPROVED') {
                        return in_array($st, ['APPROVED', 'CANJEADO']);
                    }
                    if ($status === 'REJECTED') {
                        return $st === 'REJECTED';
                    }
                    return $st === $status;
                });
            }

            // Filtro por fecha
            if ($dateFrom || $dateTo) {
                $fromTs = $dateFrom ? strtotime($dateFrom . ' 00:00:00') : 0;
                $toTs = $dateTo ? strtotime($dateTo . ' 23:59:59') : PHP_INT_MAX;

                $normalized = array_filter($normalized, function ($r) use ($fromTs, $toTs) {
                    $ts = $r['normalizedTimestamp'];
                    return $ts >= $fromTs && $ts <= $toTs;
                });
            }

            // Ordenamiento cronológico descendente seguro
            usort($normalized, function ($a, $b) {
                return $b['normalizedTimestamp'] <=> $a['normalizedTimestamp'];
            });

            $redemptions = array_values($normalized);
        } catch (\Throwable $e) {
            Log::error('Error fetching redemptions: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        }

        // Cálculo de KPIs
        $totalPoints = 0;
        $pendingCount = 0;
        $approvedCount = 0;
        foreach ($redemptions as $r) {
            $totalPoints += (int)($r['ecoPoints'] ?? 0);
            $st = $r['status'] ?? 'PENDING';
            if (in_array($st, ['PENDING', 'ACTIVO'])) {
                $pendingCount++;
            } elseif (in_array($st, ['APPROVED', 'CANJEADO'])) {
                $approvedCount++;
            }
        }

        return view('admin.redemptions.index', [
            'breadcrumbs' => ['Dashboard' => route('admin.dashboard'), 'Canjes' => null],
            'redemptions' => $redemptions,
            'search' => $search,
            'status' => $status,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'kpis' => [
                'total' => count($redemptions),
                'points' => $totalPoints,
                'pending' => $pendingCount,
                'approved' => $approvedCount,
            ]
        ]);
    }

    public function show(string $id)
    {
        try {
            $redemption = $this->redemptionRepository->find($id);
            if (!$redemption) {
                abort(404, 'Redemption not found');
            }

            // Normalizar campos para la vista de detalle
            $rawTs = $redemption['timestamp'] ?? ($redemption['createdAt'] ?? null);
            $redemption['normalizedTimestamp'] = $this->extractTimestamp($rawTs);
            $redemption['rewardName'] = $redemption['incentiveTitle'] ?? ($redemption['rewardName'] ?? ($redemption['incentiveId'] ?? 'Recompensa'));
            $redemption['ecoPoints'] = (int)($redemption['pointsSpent'] ?? ($redemption['ecoPoints'] ?? ($redemption['pointsCost'] ?? 0)));
            $redemption['redemptionCode'] = $redemption['redemptionCode'] ?? ($redemption['code'] ?? ($redemption['id'] ?? 'N/A'));

            $user = null;
            if (!empty($redemption['userId'])) {
                try {
                    $user = $this->userRepository->findByUid($redemption['userId']);
                } catch (\Throwable $e) {
                    // Ignore
                }
            }

        } catch (\Throwable $e) {
            Log::error('Error fetching redemption: ' . $e->getMessage());
            abort(404, 'Redemption not found');
        }

        return view('admin.redemptions.show', [
            'breadcrumbs' => [
                'Dashboard' => route('admin.dashboard'),
                'Redemptions' => route('admin.redemptions.index'),
                'Redemption Details' => null
            ],
            'redemption' => $redemption,
            'user'       => $user,
        ]);
    }

    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:PENDING,APPROVED,REJECTED,ACTIVO,CANJEADO'
        ]);

        try {
            $oldRedemption = $this->redemptionRepository->find($id);
            if (!$oldRedemption) {
                abort(404, 'Redemption not found');
            }

            $this->redemptionRepository->updateStatus($id, $validated['status']);

            $this->auditLogRepository->log(
                action: 'UPDATE_REDEMPTION_STATUS',
                description: "Updated redemption status to {$validated['status']}",
                userId: auth()->id() ?? 'system',
                metadata: [
                    'resource' => 'redemptions',
                    'resourceId' => $id,
                    'oldData' => ['status' => $oldRedemption['status'] ?? 'UNKNOWN'],
                    'newData' => ['status' => $validated['status']],
                ]
            );

            return redirect()->route('admin.redemptions.index')->with('success', 'Estado del canje actualizado correctamente.');
        } catch (\Throwable $e) {
            Log::error('Error updating redemption status: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al actualizar el estado del canje.');
        }
    }

    /**
     * Convierte de forma segura cualquier formato de fecha de Firestore a timestamp Unix en segundos.
     */
    private function extractTimestamp(mixed $val): int
    {
        if (!$val) return 0;

        if (is_object($val) && method_exists($val, 'get')) {
            $dt = $val->get();
            return $dt instanceof \DateTimeInterface ? $dt->getTimestamp() : 0;
        }

        if ($val instanceof \DateTimeInterface) {
            return $val->getTimestamp();
        }

        if (is_numeric($val)) {
            $num = (int)$val;
            // Si viene en milisegundos (ej. Android System.currentTimeMillis() > 10 dígitos)
            return $num > 10000000000 ? (int)($num / 1000) : $num;
        }

        return strtotime((string)$val) ?: 0;
    }
}
