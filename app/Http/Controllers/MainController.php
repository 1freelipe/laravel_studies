<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index() {
        try {
            DB::connection()->getPdo();
            echo 'OK!!';
        } catch (\Throwable $e) {
            echo 'Erro ao se conectar com o banco de dados ' . $e->getMessage();
        }
    }
}
