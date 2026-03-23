<?php

namespace App\Controllers;

class MissionVisionController extends BaseController
{
    public function index(): string
    {
        return view('pages/mission-vision');
    }
}
