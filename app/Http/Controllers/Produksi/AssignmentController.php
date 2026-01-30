<?php

namespace App\Http\Controllers\Produksi;

use App\Http\Controllers\Controller;
use App\Models\ProductionOrder;
use App\Models\User;
use App\Services\ProductionService;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    protected $productionService;

    public function __construct(ProductionService $productionService)
    {
        $this->productionService = $productionService;
    }

    public function create(ProductionOrder $order)
    {
        $users = User::whereHas('role', function($q) {
            $q->where('name', 'produksi');
        })->get();
        
        return view('produksi.assignments.create', compact('order', 'users'));
    }

    public function store(Request $request, ProductionOrder $order)
    {
        $request->validate([
            'user_ids' => ['required', 'array'],
            'user_ids.*' => ['exists:users,id'],
        ]);

        $this->productionService->assignPIC($order, $request->user_ids, auth()->id());

        return redirect()->route('produksi.orders.show', $order)
            ->with('success', 'PIC assigned successfully.');
    }
}
