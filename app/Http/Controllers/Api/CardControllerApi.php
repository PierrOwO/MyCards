<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\CardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CardControllerApi extends Controller
{
    private CardService $service;

    public function __construct()
    {
        $this->service = new CardService;
    }

    public function index(Request $request)
    {
        $userId = (int) $request->query('user_id');

        $cards = $this->service->getUserCards($userId);

        return response()->json(['status' => true, 'cards' => $cards]);
    }

    public function store(Request $request)
    {
        $initialBalance = (float) $request->input('balance', 0);
        $userId = (int) $request->input('user_id');
        $card = $this->service->createCard($initialBalance, $userId);

        return response()->json(['status' => true, 'card' => $card]);
    }

    public function show(Request $request, string $id)
    {
        $userId = (int) $request->query('user_id');
        Log::info('id : ' . $userId);
        $userOwnsCard = $this->service->checkIfUserOwnsIt($id, $userId);

        if (!$userOwnsCard['status']) {
            return response()->json($userOwnsCard);
        }

        $card = $this->service->getCardById((int)$id);
        return response()->json(['status' => true, 'card' => $card]);
    }

    public function update(Request $request, int $id)
    {
        $userId = (int) $request->input('user_id');
        $userOwnsCard = $this->service->checkIfUserOwnsIt($id, $userId);

        if (!$userOwnsCard['status']) {
            return response()->json(['status' => false, 'message' => $userOwnsCard['message']]);
        }

        $result = $this->service->activateCard($id, (int)$request->input('pin'), $userId);
        return response()->json($result);
    }

    public function destroy(int $id)
    {
        $result = $this->service->deleteCard($id);
        return response()->json($result);
    }

    public function updateBalance(Request $request, int $id)
    {
        $userId = (int) $request->input('user_id');
        $balance = (float) $request->input('value');
        $userOwnsCard = $this->service->checkIfUserOwnsIt($id, $userId);

        if (!$userOwnsCard['status']) {
            return response()->json(['status' => false, 'message' => $userOwnsCard['message']]);
        }

        $result = $this->service->updateBalance($id, $userId, $balance);
        return response()->json($result);
    }
}
