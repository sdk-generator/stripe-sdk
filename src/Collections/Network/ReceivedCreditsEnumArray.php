<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Network;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\Network\ReceivedCreditsEnum> */
final class ReceivedCreditsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\Network\ReceivedCreditsEnum::class;
}
