<?php

declare(strict_types=1);

namespace StripeSDK\Collections\ProductCatalog;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\ProductCatalog\TrialOffer> */
final class TrialOfferArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\ProductCatalog\TrialOffer::class;
}
