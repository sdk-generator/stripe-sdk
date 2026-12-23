<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoiceitemsBodyDiscounts, StringMap};
use \StripeSDK\Enums\TaxBehavior2;

final class PostInvoiceitemsBody extends DTO
{
    public int $amount;

    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public PostInvoiceitemsBodyDiscounts|string $discounts;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $invoice;

    public string|stdClass $metadata;

    public PostInvoiceitemsBodyPeriod $period;

    public PostInvoiceitemsBodyPriceData $price_data;

    public PostInvoiceitemsBodyPricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    #[Length(max: 5000)]
    public string $subscription;

    public TaxBehavior2 $tax_behavior;

    public string $tax_code;

    public StringMap $tax_rates;

    public string $unit_amount_decimal;
}
