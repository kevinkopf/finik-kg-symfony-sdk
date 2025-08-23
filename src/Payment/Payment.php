<?php

namespace KevinKopf\FinikKgPaymentBundle\Payment;

class Payment
{
    public function __construct(
        private int $amount,
        private string $paymentId,
    )
    {
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getPaymentId(): string
    {
        return $this->paymentId;
    }
}
