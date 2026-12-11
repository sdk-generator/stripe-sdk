<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Promotion;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Promotion\Code> */
final class CodeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Promotion\Code::class;
}
