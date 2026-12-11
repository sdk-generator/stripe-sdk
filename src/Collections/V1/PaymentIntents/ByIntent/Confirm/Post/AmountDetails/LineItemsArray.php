<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\LineItemsDTO> */
final class LineItemsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\LineItemsDTO::class;
}
