<?php
namespace App\Exceptions;

use Exception;

class SeatAlreadyBookedException extends Exception
{
    public function __construct(string $seatCode = '')
    {
        $message = $seatCode
            ? "Kursi {$seatCode} sudah dipesan oleh penonton lain."
            : "Kursi yang dipilih sudah tidak tersedia.";
        parent::__construct($message, 409);
    }
}
