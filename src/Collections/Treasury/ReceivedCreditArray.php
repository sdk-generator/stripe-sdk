<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Treasury\ReceivedCredit> */
final class ReceivedCreditArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Treasury\ReceivedCredit::class;
}
