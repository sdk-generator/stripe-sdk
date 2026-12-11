<?php

declare(strict_types=1);

namespace StripeSDK\Collections\ForwardedRequest;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\ForwardedRequest\Header> */
final class HeaderArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\ForwardedRequest\Header::class;
}
