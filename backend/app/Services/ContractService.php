<?php

namespace App\Services;

use App\Models\Contract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContractService
{
    public function list(array $filters): LengthAwarePaginator
    {
        $q         = $filters['q'] ?? null;
        $status    = $filters['status'] ?? null;
        $dateFrom  = $filters['date_from'] ?? null;
        $dateTo    = $filters['date_to'] ?? null;
        $perPage   = (int)($filters['per_page'] ?? 10);
        $sortBy    = $filters['sort_by'] ?? 'id';
        $sortDir   = $filters['sort_dir'] ?? 'desc';

        $query = Contract::query();

        if ($q) {
            $query->where(function ($s) use ($q) {
                $s->where('title', 'like', "%{$q}%")
                  ->orWhere('contractor_name', 'like', "%{$q}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($dateFrom) {
            $query->whereDate('start_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('start_date', '<=', $dateTo);
        }

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }
}
