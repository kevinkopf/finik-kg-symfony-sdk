<?php

namespace KevinKopf\FinikKgPaymentBundle\Exception;

use JetBrains\PhpStorm\Pure;

class SigningFailedException extends \Exception
{
    #[Pure] public function __construct()
    {
        parent::__construct("Signing failed", 0, null);
    }
}
