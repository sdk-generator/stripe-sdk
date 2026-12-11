<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment;

/**
 * PaymentPagesCheckoutSessionTotalDetailsResourceBreakdown
 */
final class PagesCheckoutSessionTotalDetailsResourceBreakdown extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discounts',
        'taxes',
    ];

    /**
     * The aggregated discounts.
     */
    public \StripeSDK\Collections\LineItems\DiscountAmountArray $discounts;
    /**
     * The aggregated tax amounts by rate.
     */
    public \StripeSDK\Collections\LineItems\TaxAmountArray $taxes;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discounts' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->discounts = new \StripeSDK\Collections\LineItems\DiscountAmountArray(\SDKGenerator\Runtime\Hydrator::models($value, \StripeSDK\DTOs\LineItems\DiscountAmount::class)) : parent::assignMember($name, $value),
            'taxes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->taxes = new \StripeSDK\Collections\LineItems\TaxAmountArray(\SDKGenerator\Runtime\Hydrator::models($value, \StripeSDK\DTOs\LineItems\TaxAmount::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
