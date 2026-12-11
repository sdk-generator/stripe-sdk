<?php

declare(strict_types=1);

namespace StripeSDK\Collections\V1\Subscriptions\Post;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\V1\Subscriptions\Post\BillingSchedulesDTO> */
final class BillingSchedulesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\V1\Subscriptions\Post\BillingSchedulesDTO::class;
}
