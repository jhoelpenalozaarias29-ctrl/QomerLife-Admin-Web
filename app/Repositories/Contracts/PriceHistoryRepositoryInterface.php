<?php

namespace App\Repositories\Contracts;

interface PriceHistoryRepositoryInterface
{
    /**
     * @return array[]
     */
    public function all(int $limit = 50): array;

    public function create(array $data): void;
}
