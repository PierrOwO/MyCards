<?php

namespace App\Http\Services;

use App\Models\Card;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CardService {

    private function getUserCard(int $id, int $userId)
    {
        return Card::where('id', $id)
                    ->where('user_id', $userId)
                    ->first();
    }
    public function getCardById(int $id)
    {
        //$card =  Card::where('id', $id)->first();
        $card = Card::find($id);
        if(!$card)
        {
            return false;
        }
        return $card;
    }

    public function generateNumber(int $length = 8): string
    {
        $digits = '';
        for ($i = 0; $i < $length; $i++) {
            $digits .= random_int(0, 9);
        }
        return $digits;
    }

    public function cardExists(string $number): bool
    {
        return Card::where('number', $number)->exists();
    }

    public function generateCardNumber(int $length = 20): string
    {
        do {
            $number = $this->generateNumber($length);
        } while ($this->cardExists($number));

        return $number;
    }


    public function checkIfUserOwnsIt(int $id, int $userId)
    {
        $card = $this->getUserCard($id, $userId);
        if (!$card) {
            return ['status' => false, 'message' => 'Unauthorised'];
        }
        return ['status' => true];
    }

    public function getUserCards($userId)
    {
        return Card::where('user_id', $userId)->get();
    }
    public function getCardData(int $id, int $userId)
    {
        $card = $this->getUserCard($id, $userId);
        if (!$card) {
            return ['status' => false, 'message' => 'Unauthorised'];
        }
        return ['status' => true, 'cardData' => $card];
    }
    public function createCard($initialBalance, $userId)
    {
        $expiry = Carbon::now()->addYears(3);
        $expiryFormatted = $expiry->format('d-m-Y');
        $card = new Card;
        $card->user_id = $userId;
        $card->number = $this->generateCardNumber();
        $card->pin = $this->generateNumber(4);
        $card->expires = $expiryFormatted;
        $card->balance = $initialBalance;
        $result = $card->save();
        if(!$result)
        {
            return [
                'status' => false,
                'message' => 'An error occurred during processing'
            ];
        }
        return ['status' => true];
    }

    public function activateCard(int $id, int $pin, int $userId)
    {
        $activationDate = Carbon::now();

        $card = $this->getUserCard($id, $userId);
        if (!$card) {
            return ['status' => false, 'message' => 'Unauthorised'];
        }
        if ($card->pin != $pin)
        {
            return ['status' => false, 'message' => 'Wrong pin'];
        }
        $card->activation_date = $activationDate;
        $card->activated = 1;
        $update = $card->update();
        if(!$update)
        {
            return [
                'status' => false,
                'message' => 'An error occurred during processing'
            ];
        }
        return [
            'status' => true,
            'message' => 'Card activated successfully'
        ];
    }

    public function updateBalance(int $id, int $userId, float $balance)
    {
        Log::info('balance '. $balance);
        $check = $this->getUserCard($id, $userId);
        if (!$check) {
            return ['status' => false, 'message' => 'Unauthorised'];
        }
        $card = $this->getCardById($id);
        $oldBalance  = (float)$card->balance;
        $newBalance = (float)$oldBalance - (float)$balance;
        Log::info('value '. (float)$balance . ' oldBalance '. (float)$oldBalance . ' new balance :' . (float)$newBalance);
        if($newBalance < 0) {
            return ['status' => false, 'message' => 'No enough money on card'];
        }
        $card->balance = (float)$newBalance;
        $update = $card->update();
        if(!$update)
        {
            return [
                'status' => false,
                'message' => 'An error occurred during processing'
            ];
        }
        return [
            'status' => true,
            'message' => 'Card activated successfully'
        ];
    }

    public function deleteCard(int $id)
    {
        $card = Card::find($id);
        if(!$card)
        {
            return [
                'status' => false,
                'message' => 'Card not found'
            ];
        }
        $deletion = $card->delete();
        if(!$deletion)
        {
            return [
                'status' => false,
                'message' => 'An error occurred during processing'
            ];
        }
        return [
            'status' => true,
            'message' => 'Card deleted successfully'
        ];
    }

}
