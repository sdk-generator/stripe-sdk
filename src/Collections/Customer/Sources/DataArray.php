<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Customer\Sources;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Customer\Sources\DataDTO> */
final class DataArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Customer\Sources\DataDTO::class;
}
