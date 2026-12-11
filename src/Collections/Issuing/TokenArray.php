<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Issuing;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Issuing\Token> */
final class TokenArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Issuing\Token::class;
}
