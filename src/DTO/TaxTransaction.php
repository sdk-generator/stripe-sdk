<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Type75;

final class TaxTransaction extends DTO
{
    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $customer;

    #[Required]
    public TaxProductResourceCustomerDetails $customer_details;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?TaxTransactionLineItems $line_items;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'tax.transaction';

    #[Required]
    public int $posted_at;

    #[Required, Length(max: 5000)]
    public string $reference;

    public ?TaxProductResourceTaxTransactionResourceReversal $reversal;

    public ?TaxProductResourceShipFromDetails $ship_from_details;

    public ?TaxProductResourceTaxTransactionShippingCost $shipping_cost;

    #[Required]
    public int $tax_date;

    #[Required]
    public Type75 $type;
}
