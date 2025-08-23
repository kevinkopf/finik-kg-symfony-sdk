<?php

namespace KevinKopf\FinikKgPaymentBundle\Exception;

use JetBrains\PhpStorm\Pure;

class InvalidTimestampException extends \Exception
{
    #[Pure] public function __construct()
    {
        parent::__construct("A valid UNIX timestamp must be provided in the header", 0, null);
    }
}
