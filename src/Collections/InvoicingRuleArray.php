<?php

declare(strict_types=1);

namespace StripeSDK\Collections;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\InvoicingRule> */
final class InvoicingRuleArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\InvoicingRule::class;
}
