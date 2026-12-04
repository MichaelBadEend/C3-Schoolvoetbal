<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CoachController extends Controller
{
    public function createTeam()
    {
        return view('coach.createTeam');
    }
}
