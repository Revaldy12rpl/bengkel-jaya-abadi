<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Product;
use App\Models\WorkOrderPart;

class StoreWorkOrderPartRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'jumlah'     => ['required', 'integer', 'min:1'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $product = Product::find($this->product_id);
            if (! $product) return;

            $workOrderId = $this->route('id');

            $reserved = WorkOrderPart::where('product_id', $product->id)
                ->where('terpakai', false)
                ->where('work_order_id', '!=', $workOrderId)
                ->whereHas('workOrder', fn ($q) => $q->whereIn('status', ['menunggu', 'dikerjakan']))
                ->sum('jumlah');

            $available = $product->quantity - $reserved;

            if ($this->jumlah > $available) {
                $validator->errors()->add('jumlah', "BR-06: Stok tersedia {$product->name} hanya {$available}.");
            }
        });
    }
}
