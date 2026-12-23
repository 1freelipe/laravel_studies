<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller{
//     public function index() {
//         // show all datas for a table
//         $clients = DB::table('clients')->get();
//         $this->showDataTable($clients);
//     }

//     private function showData(Object $data){
//         echo '<pre>';
//         print_r($data);
//         echo '<pre>';
//     }

//     private function showDataTable(Object $data){
//         echo '<table border="1"';
//         // header
//         echo '<tr>';
//             foreach ($data[0] as $key => $value) {
//                 echo '<th>' . $key . '</th>';
//             }
//         echo '</tr>';

//         echo '<tbody>';
//             foreach ($data as $row) {
//                 echo '<tr>';
//                 foreach ($row as $key => $value) {
//                     echo '<th>' . $value . '</th>';
//                 }
//                 echo '</tr>';
//             }
//         echo '</tbody>';

//         echo '</table>';
//     }

    // // to present to array
    // public function index() {
    //     $clients = DB::table('clients')->get()->toArray();
    //     $this->showData($clients);
    // }

    // to present to array the associative arrays
    // public function index() {
    //     $results = DB::table('products')->get()->map(function($item) {
    //         return (array) $item;
    //     });

    //     $this->showData($results->all());
    // }

    // to present data for results
    // public function index(){
    //     $products = DB::table('products')->get();
    //     foreach ($products as $product) {
    //         echo $product->product_name . '<br>';
    //     }
    // }

    // some columns
    // public function index() {
    //     $products = DB::table('products')->get(['product_name', 'price']);

    //     $this->showDataTable($products);
    // }

    // private function showData(Array $data) {
    //     echo '<pre>';
    //     print_r($data);
    //     echo '<pre>';
    // }

    // private function showDataTable(Object $data){
    //     echo '<table border="1"';
    //     // header
    //     echo '<tr>';
    //         foreach ($data[0] as $key => $value) {
    //             echo '<th>' . $key . '</th>';
    //         }
    //     echo '</tr>';

    //     echo '<tbody>';
    //         foreach ($data as $row) {
    //             echo '<tr>';
    //             foreach ($row as $key => $value) {
    //                 echo '<th>' . $value . '</th>';
    //             }
    //             echo '</tr>';
    //         }
    //     echo '</tbody>';

    //     echo '</table>';
    // }

    // pluck - to obtain simple datas in the specific column
    // public function index() {
    //     $results = DB::table('products')->pluck('product_name');

    //     $this->showData($results->all());
    // }

    // first line and last line
    // public function index() {
    //     $products = DB::table('products')->get()->first();
    //     $products1 = DB::table('products')->get()->last();

    //     $this->showData($products, $products1);
    // }

    // private function showData(Object $data, Object $data1) {
    //     echo '<pre>';
    //     print_r($data);
    //     print_r($data1);
    //     echo '<pre>';
    // }

    // public function index() {
    //     $results = DB::table('products')->find(11);

    //     $this->showData($results);
    // }

    // private function showData(Object $data){
    //     echo '<pre>';
    //     print_r($data);
    //     echo '<pre>';
    // }

    // // select with where
    // public function index() {
    //     $products = DB::table('products')->where('id', ">=", 10)->get();

    //     $this->showData($products);
    // }

    // private function showData(Object $data){
    //     echo '<pre>';
    //     print_r($data);
    //     echo '<pre>';
    // }

    // public function index(){
    //     $products = DB::table('products')
    //             ->select('product_name', 'price')
    //             ->get();

    //     $this->showDataTable($products);
    // }

    // // SELECT * FROM products WHERE price > 50
    // public function index(){
    //     $products = DB::table('products')
    //                 ->where('price', ">", 50)
    //                 ->get();

    //     $this->showDataTable($products);
    // }

    // // SELECT * FROM products WHERE price > 50 AND product_name LIKES "A%"
    // public function index(){
    //     $products = DB::table('products')
    //                 ->where('price', ">", 50)
    //                 ->where('product_name', 'like', 'A%')
    //                 ->get();

    //     $this->showDataTable($products);
    // }

    // SELECT * FROM products WHERE price > 50 OR product_name LIKE "A%"
    // public function index(){
    //     $results = DB::table('products')
    //                 ->where('price', ">", 80)
    //                 ->orWhere('product_name', 'like', '$A')
    //                 ->get();

    //     $this->showDataTable($results);
    // }

    // public function index(){
    //     $products = DB::table('products')
    //                 ->where([
    //                     ['price', '>', 80],
    //                     ['product_name', 'like', '%A']
    //                 ])->get();

    //     $this->showDataTable($products);
    // }

    // select with anonymous function
    // public function index(){
    //     $products = DB::table('products')
    //                 ->where('price', ">", 80)
    //                 ->orWhere(function(Builder $query) {
    //                     $query->where('product_name', 'Banana')
    //                     ->orWhere('product_name', 'Cereja');
    //                 })->get();

    //     $this->showDataTable($products);
    // }

    // select with not like
    // public function index(){
    //     $products = DB::table('products')
    //                 ->where('product_name', 'not like', 'A%')
    //                 ->get();

    //     $this->showDataTable($products);
    // }

    // public function index(){
    //     $products = DB::table('products')
    //                 ->whereNot('product_name', 'like', 'A%')
    //                 ->get();

    //     $this->showDataTable($products);
    // }

    // public function index(){
    //     $results = DB::table('clients')
    //                 ->where('email', 'like', '%tr%')
    //                 ->orWhere('client_name', 'like', '%tr%')
    //                 ->get();

    //     $this->showDataTable($results);
    // }

    // public function index(){
        // $results = DB::table('clients')
        //             ->whereAny(['client_name', 'email'], 'like', '%cl%')
        //             ->get();

        // $this->showDataTable($results);

        // $results = DB::table('products')
        //         ->whereBetween('price', [25, 50])
        //         ->get();

    //     $results = DB::table('products')
    //                 ->whereIn('id', [1, 2, 3])
    //                 ->get();

    //     $this->showDataTable($results);
    // }

    // agregates datas
    // public function index(){
        // $count = DB::table('products')
        //         ->count();
        // $maxPrice = DB::table('products')->max('price');
        // $minPrice = DB::table('products')->min('price');
        // $avgPrice = DB::table('products')->avg('price');
        // $sumPrices = DB::table('products')->sum('price');

        // echo '<pre>';
        // print_r([
        //     'count' => $count,
        //     'maxPrice' => $maxPrice,
        //     'minPrice' => $minPrice,
        //     'average' => $avgPrice,
        //     'sumPrices' => $sumPrices
        // ]);
        // echo '<pre>';

    //     $results = DB::table('products')
    //                 ->orderBy('price', 'asc')
    //                 ->limit(3)
    //                 ->get();

    //     $this->showDataTable($results);
    // }

    public function index() {
        // INSERT
        // add a new client
        // $new_client = [
        //     'client_name' => 'Felipe Rodrigues',
        //     'email' => 'felipe.rodrigues@email.com'
        // ];

        // DB::table('clients')
        //         ->insert([
        //             'client_name' => 'Felipe Rodrigues Teixeira',
        //             'email' => 'felipe.rodrigues2@email.com'
        //         ]);

        // add more clients
        // DB::table('clients')
        //     ->insert([
        //         [
        //             'client_name' => 'Cliente 1',
        //             'email' => 'cliente1@email.com',
        //             'created_at' => Carbon::now()
        //         ],
        //         [
        //             'client_name' => 'Cliente 2',
        //             'email' => 'cliente2@email.com',
        //             'created_at' => Carbon::now()
        //         ]
        //     ]);


        // UPDATE
        // DB::table('clients')
        //     ->where('id', 1)
        //     ->update([
        //         'client_name' => 'Lauro Tereso Nunes'
        //     ]);

        // HARD DELETE
        // DB::table('clients')
        //     ->where('id', 10)
        //     ->delete();

        // SOFT DELETE
        // DB::table('clients')
        //     ->where('id', 11)
        //     ->update([
        //         'deleted_at' => Carbon::now()
        //     ]);
    }

    private function showData($data){
        echo '<pre>';
        print_r($data);
        echo '<pre>';
    }

    private function showDataTable(Object $data){
        echo '<table border="1"';
        // header
        echo '<tr>';
            foreach ($data[0] as $key => $value) {
                echo '<th>' . $key . '</th>';
            }
        echo '</tr>';

        echo '<tbody>';
            foreach ($data as $row) {
                echo '<tr>';
                foreach ($row as $key => $value) {
                    echo '<th>' . $value . '</th>';
                }
                echo '</tr>';
            }
        echo '</tbody>';

        echo '</table>';
    }
}
