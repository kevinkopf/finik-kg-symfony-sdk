<?php

namespace KevinKopf\FinikKgPaymentBundle\Exception;

use JetBrains\PhpStorm\Pure;

class InvalidSignatureException extends \Exception
{
    #[Pure] public function __construct()
    {
        parent::__construct("Invalid signature was provided.", 0, null);
    }
}
