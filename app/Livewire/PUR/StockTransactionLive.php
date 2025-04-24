<?php

namespace App\Livewire\PUR;

use App\Models\PUR\StockStore;
use Livewire\Component;
use App\Models\PUR\ProductStore;
use Illuminate\Support\Facades\DB;

class StockTransactionLive extends Component
{
    public $transactionType = 'receive';
    public $products = [];
    public $selectedProduct;
    public $quantity = 1;
    public $notes = '';

    protected $rules = [
        'selectedProduct' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1',
        'notes' => 'nullable|string|max:500'
    ];

    public function mount()
    {
        $this->products = ProductStore::orderBy('name')->get();
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            $product = ProductStore::find($this->selectedProduct);

            StockStore::create([
                'product_id' => $this->selectedProduct,
                'transaction_type' => $this->transactionType,
                'quantity' => $this->transactionType === 'receive' ? $this->quantity : -$this->quantity,
                'notes' => $this->notes,
                // 'user_id' => auth()->id()
            ]);

            // Check minimum stock and trigger alert if needed
            $currentStock = $product->current_stock;
            if ($currentStock <= $product->min_stock) {
                $this->dispatch('notify',
                    type: 'warning',
                    message: "สินค้า {$product->name} มีจำนวนต่ำกว่าขั้นต่ำ ({$product->min_stock})"
                );
            }
        });

        $this->reset(['selectedProduct', 'quantity', 'notes']);
        $this->dispatch('notify',
            type: 'success',
            message: 'บันทึกการเคลื่อนไหวสินค้าเรียบร้อยแล้ว'
        );
    }
    public function render()
    {
        return view('livewire.pur.stock-transaction-live');
    }
}
