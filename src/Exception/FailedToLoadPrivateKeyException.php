<?php

namespace KevinKopf\FinikKgPaymentBundle\Exception;

use JetBrains\PhpStorm\Pure;

class FailedToLoadPrivateKeyException extends \Exception
{
    #[Pure] public function __construct()
    {
        parent::__construct("Failed to load private key", 0, null);
    }
}
