<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index() {
        $clients = DB::table('clients')->get();
        $this->showDataTable($clients);
    }

    private function showData(Object $data){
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
