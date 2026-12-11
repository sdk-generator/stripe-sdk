<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Forwarding;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Forwarding\Request> */
final class RequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Forwarding\Request::class;
}
