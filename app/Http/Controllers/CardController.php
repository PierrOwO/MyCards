<?php

namespace App\Http\Controllers;

use App\Http\Services\CardService;
use Illuminate\Http\Request;

class CardController extends Controller
{
    protected CardService $service;
    public function __construct()
    {
        $this->service = new CardService;
    }
    public function index() {

        return view('cards.index');

    }
    public function show($id) {

        $card = $this->service->getCardById((int)$id);
        if(!$card)
        {
            abort(404, 'no data found');
        }
        return view('cards.show', ['card' => $card]);

    }
}
