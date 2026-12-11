<?php

declare(strict_types=1);

namespace StripeSDK\Collections\TerminalReaderReaderResource;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\TerminalReaderReaderResource\LineItem> */
final class LineItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\TerminalReaderReaderResource\LineItem::class;
}
