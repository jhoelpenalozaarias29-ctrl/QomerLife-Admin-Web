<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Contracts\TransactionRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function __construct(
        private readonly TransactionRepositoryInterface $transactionRepository,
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
            Log::warning('Error loading user map in TransactionController: ' . $e->getMessage());
        }
        return $map;
    }

    public function index(Request $request)
    {
        $transactions = [];
        $search   = trim($request->query('search', ''));
        $material = strtoupper(trim($request->query('material', '')));
        $dateFrom = $request->query('date_from');
        $dateTo   = $request->query('date_to');

        try {
            $userMap = $this->getUserMap();
            $all = $this->transactionRepository->all();

            // Enriquecer transacciones con nombre y email del usuario
            $all = array_map(function ($tx) use ($userMap) {
                $uid = $tx['userId'] ?? null;
                if ($uid && isset($userMap[$uid])) {
                    $tx['userName']  = $userMap[$uid]['name'];
                    $tx['userEmail'] = $userMap[$uid]['email'];
                } else {
                    $tx['userName']  = $uid ? 'Usuario (' . substr($uid, 0, 8) . '...)' : 'Anónimo';
                    $tx['userEmail'] = '';
                }
                return $tx;
            }, $all);

            // Filtro por búsqueda rápida
            if ($search !== '') {
                $searchLower = strtolower($search);
                $all = array_filter($all, function ($tx) use ($searchLower) {
                    return str_contains(strtolower($tx['token']     ?? ''), $searchLower)
                        || str_contains(strtolower($tx['id']        ?? ''), $searchLower)
                        || str_contains(strtolower($tx['userId']    ?? ''), $searchLower)
                        || str_contains(strtolower($tx['userName']  ?? ''), $searchLower)
                        || str_contains(strtolower($tx['userEmail'] ?? ''), $searchLower)
                        || str_contains(strtolower($tx['machineId'] ?? ''), $searchLower);
                });
            }

            if ($material !== '') {
                $all = array_filter($all, function ($tx) use ($material) {
                    return strtoupper($tx['material'] ?? '') === $material;
                });
            }

            if ($dateFrom || $dateTo) {
                $fromTs = $dateFrom ? strtotime($dateFrom . ' 00:00:00') : 0;
                $toTs   = $dateTo ? strtotime($dateTo . ' 23:59:59') : PHP_INT_MAX;

                $all = array_filter($all, function ($tx) use ($fromTs, $toTs) {
                    $ts = $this->getTs($tx);
                    return $ts >= $fromTs && $ts <= $toTs;
                });
            }

            usort($all, fn($a, $b) => $this->getTs($b) <=> $this->getTs($a));

            $transactions = array_values($all);

        } catch (\Exception $e) {
            Log::error('Error fetching transactions: ' . $e->getMessage());
        }

        $totalPoints = 0;
        $totalBottles = 0;
        $totalCans = 0;
        foreach ($transactions as $t) {
            $totalPoints += (int)($t['ecoPoints'] ?? 0);
            $totalBottles += (int)($t['plasticBottlesCount'] ?? ($t['bottles'] ?? 0));
            $totalCans += (int)($t['aluminumCansCount'] ?? ($t['cans'] ?? 0));
        }

        return view('admin.transactions.index', [
            'breadcrumbs'  => ['Dashboard' => route('admin.dashboard'), 'Transacciones' => null],
            'transactions' => $transactions,
            'search'       => $search,
            'material'     => $material,
            'date_from'    => $dateFrom,
            'date_to'      => $dateTo,
            'kpis'         => [
                'total'   => count($transactions),
                'points'  => $totalPoints,
                'bottles' => $totalBottles,
                'cans'    => $totalCans,
            ]
        ]);
    }

    private function getTs(array $item): int
    {
        $val = $item['fechaCreacion'] ?? $item['createdAt'] ?? null;
        if (!$val) return 0;
        if (is_object($val) && method_exists($val, 'get')) return $val->get()->getTimestamp();
        if ($val instanceof \DateTimeInterface) return $val->getTimestamp();
        return is_numeric($val) ? (int)$val : (strtotime((string)$val) ?: 0);
    }

    public function show(string $id)
    {
        try {
            $transaction = $this->transactionRepository->find($id);
            if (!$transaction) {
                abort(404, 'Transaction not found');
            }

            $user = null;
            if (!empty($transaction['userId'])) {
                try {
                    $user = $this->userRepository->findByUid($transaction['userId']);
                } catch (\Throwable $e) {
                    // Ignore
                }
            }
        } catch (\Exception $e) {
            Log::error('Error fetching transaction: ' . $e->getMessage());
            abort(404, 'Transaction not found');
        }

        return view('admin.transactions.show', [
            'breadcrumbs' => [
                'Dashboard' => route('admin.dashboard'),
                'Transacciones' => route('admin.transactions.index'),
                'Detalle' => null
            ],
            'transaction' => $transaction,
            'user'        => $user
        ]);
    }
}
