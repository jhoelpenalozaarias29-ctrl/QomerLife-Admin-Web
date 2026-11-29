<?php

namespace App\Repositories\Firestore;

use App\Repositories\Contracts\PriceHistoryRepositoryInterface;
use App\Services\Firebase\FirestoreClient;
use Illuminate\Support\Str;

class FirestorePriceHistoryRepository implements PriceHistoryRepositoryInterface
{
    private string $collectionName = 'price_history';

    public function __construct(
        private readonly FirestoreClient $firestore
    ) {
    }

    public function all(int $limit = 50): array
    {
        $documents = $this->firestore->collection($this->collectionName)->documents();
        $history = [];
        foreach ($documents as $doc) {
            if ($doc->exists()) {
                $data = $doc->data();
                $data['id'] = $doc->id();
                $history[] = $data;
            }
        }

        // Ordenar cronológicamente descendente
        usort($history, function ($a, $b) {
            $tsA = $this->getTimestamp($a);
            $tsB = $this->getTimestamp($b);
            return $tsB <=> $tsA;
        });

        return array_slice($history, 0, $limit);
    }

    public function create(array $data): void
    {
        $id = $data['id'] ?? (string) Str::uuid();
        $data['id'] = $id;
        if (!isset($data['createdAt'])) {
            $data['createdAt'] = (new \DateTimeImmutable())->format('Y-m-d H:i:s');
        }
        if (!isset($data['timestamp'])) {
            $data['timestamp'] = (new \DateTimeImmutable())->getTimestamp();
        }

        $this->firestore->collection($this->collectionName)->document($id)->set($data);
    }

    private function getTimestamp(array $item): int
    {
        if (isset($item['timestamp']) && is_numeric($item['timestamp'])) {
            return (int) $item['timestamp'];
        }
        if (isset($item['createdAt'])) {
            $val = $item['createdAt'];
            if ($val instanceof \DateTimeInterface) return $val->getTimestamp();
            if (is_numeric($val)) return (int) $val;
            return strtotime((string) $val) ?: 0;
        }
        return 0;
    }
}
