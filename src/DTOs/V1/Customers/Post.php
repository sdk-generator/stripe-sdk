<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Customers\Post\TaxIdData;
use \StripeSDK\DTOs\V1\Customers\Post\{CashBalance, InvoiceSettings, Tax};
use \StripeSDK\DTOs\V1\Customers\Post\Address\Option1;
use \StripeSDK\DTOs\V1\Customers\Post\Shipping\Option1 as ShippingOption1;
use \StripeSDK\Enums\V1\Customers\ByCustomer\PostTaxExempt;

final class Post extends DTO
{
    public string|Option1 $address;

    public int $balance;

    public string $business_name;

    public CashBalance $cash_balance;

    #[Length(max: 5000)]
    public string $description;

    #[Length(max: 512)]
    public string $email;

    public StringMap $expand;

    public string $individual_name;

    #[Length(max: 5000)]
    public string $invoice_prefix;

    public InvoiceSettings $invoice_settings;

    public string|stdClass $metadata;

    #[Length(max: 256)]
    public string $name;

    public int $next_invoice_sequence;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 20)]
    public string $phone;

    public StringMap $preferred_locales;

    public string|ShippingOption1 $shipping;

    #[Length(max: 5000)]
    public string $source;

    public Tax $tax;

    public PostTaxExempt $tax_exempt;

    public TaxIdData $tax_id_data;

    #[Length(max: 5000)]
    public string $test_clock;
}
