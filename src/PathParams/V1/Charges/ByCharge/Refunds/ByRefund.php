<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Charges\ByCharge\Refunds;

final class ByRefund extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'charge',
        'refund',
    ];

    public string $charge;
    public string $refund;

    public function __construct(string $charge, string $refund)
    {
        $this->charge = $charge;
        $this->refund = $refund;
        $this->validateLevel('request');
    }
}
