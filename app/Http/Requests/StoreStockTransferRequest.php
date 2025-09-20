<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockTransferRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() != null;
    }

    public function rules()
    {
        return [
            'from_warehouse_id' => ['required', 'exists:warehouses,id', 'different:to_warehouse_id'],
            'to_warehouse_id' => ['required', 'exists:warehouses,id'],
            'inventory_item_id' => ['required', 'exists:inventory_items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'from_warehouse_id.required' => 'Source warehouse is required.',
            'from_warehouse_id.exists' => 'Selected source warehouse does not exist.',
            'from_warehouse_id.different' => 'Source and destination warehouses must be different.',
            'to_warehouse_id.required' => 'Destination warehouse is required.',
            'to_warehouse_id.exists' => 'Selected destination warehouse does not exist.',
            'inventory_item_id.required' => 'Inventory item is required.',
            'inventory_item_id.exists' => 'Selected inventory item does not exist.',
            'quantity.required' => 'Quantity is required.',
            'quantity.integer' => 'Quantity must be an integer.',
            'quantity.min' => 'Quantity must be at least 1.',
        ];
    }
}
