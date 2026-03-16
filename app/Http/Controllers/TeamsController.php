<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeamsController extends Controller
{
    public function teams(){
        $teams = [
            [
                'name' => "nsem Confident",
                "email" => "nsem@gmail.com"
            ],
            [
                'name' => "Ammbo Miracle",
                "email" => "ambo@gmail.com"
            ],
            [
                'name' => "Nkuma victory",
                "email" => "nkuma@gmail.com"
            ],
            [
                'name' => "Anki Gilber",
                "email" => "anki@gmail.com"
            ],
            [
                'name' => "Atokoro Micheal",
                "email" => "atokoro@gmail.com"
            ]
        ];
        return view('teams', compact('teams'));
    }
}
