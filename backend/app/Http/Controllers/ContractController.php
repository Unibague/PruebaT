<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        $query = Contract::query()->whereNull('deleted_at');

        if ($request->q) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->q.'%')
                  ->orWhere('contractor_name', 'like', '%'.$request->q.'%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date_from) {
            $query->whereDate('start_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('end_date', '<=', $request->date_to);
        }

        return $query->paginate($request->per_page ?? 10);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        return Contract::create($data);
    }

    public function show(Contract $contract)
    {
        return $contract;
    }

    public function update(Request $request, Contract $contract)
    {
        $data = $this->validateData($request);
        $contract->update($data);
        return $contract;
    }

    public function destroy(Contract $contract)
    {
        $contract->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'contractor_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => [
                'required',
                Rule::in(['draft', 'active', 'terminated', 'cancelled']),
            ],
            'description' => 'nullable|string',
        ]);
    }
}
