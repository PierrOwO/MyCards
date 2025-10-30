<?php

namespace App\Http\Services;

use App\Models\Card;
use App\Models\CardHistory;
use Illuminate\Support\Facades\Auth;

class CardHistoryService {

    public function getCardHistory(int $id)
    {
        $history = CardHistory::where('card_id', $id)->get();
        if($history->isEmpty())
        {
            return ['status' => false, 'message' => 'No data found'];
        }
        return ['status' => true, 'data' => $history];
    }

    public function getUserCardsHistory(int $userId)
    {
        $history = CardHistory::where('user_id',$userId)->get();
        if(!$history)
        {
            return ['status' => false, 'message' => 'No data found'];
        }
        return ['status' => true, 'data' => $history];
    }

    public function createRow(int $id, float $value, int $userId)
    {
        $card = Card::find($id);
        if(!$card)
        {
            return ['status' => false, 'message' => 'No data found'];
        }
        $historyRow = new CardHistory;
        $historyRow->card_id = $id;
        $historyRow->user_id =$userId;
        $historyRow->value = $value;
        $result = $historyRow->save();
        if(!$result)
        {
            return ['status' => false, 'message' => 'An error occurred during processing'];
        }
        return ['status' => true, 'message' => 'History row created successfully'];
    }
    public function deleteRow(int $id)
    {
        $historyRow = CardHistory::find($id);
        if(!$historyRow)
        {
            return ['status' => false, 'message' => 'No data found'];
        }
        $deletion = $historyRow->delete();
        if(!$deletion)
        {
            return ['status' => false, 'message' => 'An error occurred during processing'];
        }
        return ['status' => true, 'message' => 'History row deleted successfully'];
    }

}
