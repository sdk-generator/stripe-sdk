<?php

declare(strict_types=1);

namespace StripeSDK\Collections\CardLogo;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\CardLogo\RejectionReasonsEnum> */
final class RejectionReasonsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\CardLogo\RejectionReasonsEnum::class;
}
