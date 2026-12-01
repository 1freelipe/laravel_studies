<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController
{
    public function showPage(): View
    {
        // Linguas que as pessoas falam
        $languages = [
            'Felipe' => [
                'Portugues',
                'Ingles'
            ],
            'Joao' => [
                'Portugues',
                'Espanhol',
                'Italiano'
            ],
            'Maria' => [
                'Portugues',
                'Frances',
                'Ingles'
            ],
        ];

        return view ('home', ['people_languages' => $languages]);
    }
}
