<?php

namespace App\Http\Controllers;

use App\Http\Services\CardHistoryService;
use Illuminate\Http\Request;

class CardHistoryController extends Controller
{
    protected CardHistoryService $service;
    public function __construct()
    {
        $this->service = new CardHistoryService;
    }
    public function index() {

        return view('history.index');

    }
}
