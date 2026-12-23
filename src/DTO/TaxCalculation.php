<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxCalculationTaxBreakdown;

final class TaxCalculation extends DTO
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

    public ?TaxCalculationLineItems $line_items;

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
    public TaxCalculationTaxBreakdown $tax_breakdown;

    #[Required]
    public int $tax_date;
}
