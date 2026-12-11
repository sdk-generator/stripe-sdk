<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Terminal;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Terminal\Reader> */
final class ReaderArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Terminal\Reader::class;
}
