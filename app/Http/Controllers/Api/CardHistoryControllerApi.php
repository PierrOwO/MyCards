<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Services\CardHistoryService;

class CardHistoryControllerApi extends Controller
{
    protected CardHistoryService $service;

    public function __construct()
    {
        $this->service = new CardHistoryService;
    }

    public function indexByCard(Request $request, int $cardId)
    {
        $userId = (int) $request->query('user_id');
        return response()->json($this->service->getCardHistory($cardId, $userId));
    }

    public function indexByUser(Request $request)
    {
        $userId = (int) $request->query('user_id');
        return response()->json($this->service->getUserCardsHistory($userId));
    }

    public function store(Request $request, int $cardId)
    {
        $request->validate([
            'value' => 'required|numeric',
            'user_id' => 'required|integer'
        ]);

        $userId = (int) $request->input('user_id');

        return response()->json(
            $this->service->createRow($cardId, $request->input('value'), $userId)
        );
    }

    public function destroy(int $id)
    {
        return response()->json($this->service->deleteRow($id));
    }
}
