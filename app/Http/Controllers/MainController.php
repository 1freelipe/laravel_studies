<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller{
    public function index() {
        $products = Product::all()->toArray();
        echo '<pre>';
        print_r($products);
        echo '<pre>';
    }
}
