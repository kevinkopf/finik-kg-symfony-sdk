<?php

namespace KevinKopf\FinikKgPaymentBundle\Exception;

use JetBrains\PhpStorm\Pure;

class UnknownErrorException extends \Exception
{
    #[Pure] public function __construct()
    {
        parent::__construct("Unknown error.", 0, null);
    }
}
