<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Person> */
final class PersonArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Person::class;
}
