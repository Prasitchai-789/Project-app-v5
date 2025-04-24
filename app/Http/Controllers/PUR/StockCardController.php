<?php

namespace App\Http\Controllers\PUR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StockCardController extends Controller
{
    public function ProductList()
    {
        return view('pur.product-list-index');
    }
    public function StockTransaction()
    {
        return view('pur.stock-transaction-index');
    }
}
