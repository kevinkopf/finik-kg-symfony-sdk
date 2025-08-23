<?php

namespace KevinKopf\FinikKgPaymentBundle\Exception;

use JetBrains\PhpStorm\Pure;

class InvalidAmountException extends \Exception
{
    #[Pure] public function __construct()
    {
        parent::__construct("An invalid amount is provided. Amount must be greater than 0.", 0, null);
    }
}
