<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\ApplicationFee> */
final class ApplicationFeeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\ApplicationFee::class;
}
