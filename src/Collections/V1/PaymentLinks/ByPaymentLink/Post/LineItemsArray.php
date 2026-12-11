<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\LineItemsDTO> */
final class LineItemsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\LineItemsDTO::class;
}
