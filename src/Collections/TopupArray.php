<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Topup> */
final class TopupArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Topup::class;
}
