<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostTaxCalculationsBodyLineItems, StringMap};

final class PostTaxCalculationsBody extends DTO
{
    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    public PostTaxCalculationsBodyCustomerDetails $customer_details;

    public StringMap $expand;

    #[Required]
    public PostTaxCalculationsBodyLineItems $line_items;

    public PostTaxCalculationsBodyShipFromDetails $ship_from_details;

    public PostTaxCalculationsBodyShippingCost $shipping_cost;

    public int $tax_date;
}
