<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryItemController extends Controller
{
    // Search & list with pagination
    public function index(Request $request): JsonResponse
    {
        $query = InventoryItem::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%'.$request->name.'%');
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        $perPage = $request->get('per_page', config('inventory.per_page', 15));
        return $this->success(['result'=>$query->paginate($perPage)]);
    }

}
