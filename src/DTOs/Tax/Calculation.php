<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Tax;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxProductResourceTaxBreakdownArray;
use \StripeSDK\DTOs\{
    TaxProductResourceCustomerDetails, TaxProductResourceShipFromDetails, TaxProductResourceTaxCalculationShippingCost
};
use \StripeSDK\DTOs\Tax\Calculation\LineItems;

final class Calculation extends DTO
{
    #[Required]
    public int $amount_total;

    #[Required, Length(max: 5000)]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $customer;

    #[Required]
    public TaxProductResourceCustomerDetails $customer_details;

    public ?int $expires_at;

    #[Length(max: 5000), NullableField]
    public ?string $id;

    public ?LineItems $line_items;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'tax.calculation';

    public ?TaxProductResourceShipFromDetails $ship_from_details;

    public ?TaxProductResourceTaxCalculationShippingCost $shipping_cost;

    #[Required]
    public int $tax_amount_exclusive;

    #[Required]
    public int $tax_amount_inclusive;

    #[Required]
    public TaxProductResourceTaxBreakdownArray $tax_breakdown;

    #[Required]
    public int $tax_date;
}
