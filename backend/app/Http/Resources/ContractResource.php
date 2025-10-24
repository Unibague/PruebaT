<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContractResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
   public function toArray($request): array
{
    return [
        'id'              => $this->id,
        'title'           => $this->title,
        'contractor_name' => $this->contractor_name,
        'amount'          => (float)$this->amount,
        'start_date'      => $this->start_date?->toDateString(),
        'end_date'        => $this->end_date?->toDateString(),
        'status'          => $this->status,
        'description'     => $this->description,
        'created_at'      => $this->created_at?->toISOString(),
        'updated_at'      => $this->updated_at?->toISOString(),
    ];
}

}
