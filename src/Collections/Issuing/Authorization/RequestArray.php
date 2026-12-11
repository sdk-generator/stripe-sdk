<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Issuing\Authorization;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Issuing\Authorization\Request> */
final class RequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Issuing\Authorization\Request::class;
}
