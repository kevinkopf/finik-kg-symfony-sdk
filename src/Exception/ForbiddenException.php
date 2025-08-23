<?php

namespace KevinKopf\FinikKgPaymentBundle\Exception;

use JetBrains\PhpStorm\Pure;

class ForbiddenException extends \Exception
{
    #[Pure] public function __construct()
    {
        parent::__construct("Forbidden.", 0, null);
    }
}
