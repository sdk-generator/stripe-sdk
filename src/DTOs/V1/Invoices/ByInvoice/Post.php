<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Invoices\ByInvoice\Post\{CustomFields, Discounts};
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\{AutomaticTax, Issuer, PaymentSettings, Rendering};
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\Option1;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingDetails\Option1 as ShippingDetailsOption1;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\TransferData\Option1 as TransferDataOption1;
use \StripeSDK\Enums\InvoiceCollectionMethod;

final class Post extends DTO
{
    public StringMap|string $account_tax_ids;

    public int $application_fee_amount;

    public bool $auto_advance;

    public AutomaticTax $automatic_tax;

    public int $automatically_finalizes_at;

    public InvoiceCollectionMethod $collection_method;

    public CustomFields|string $custom_fields;

    public int $days_until_due;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public string $default_source;

    public StringMap|string $default_tax_rates;

    #[Length(max: 1500)]
    public string $description;

    public Discounts|string $discounts;

    public int $due_date;

    public int|string $effective_at;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $footer;

    public Issuer $issuer;

    public string|stdClass $metadata;

    public string $number;

    public string $on_behalf_of;

    public PaymentSettings $payment_settings;

    public Rendering $rendering;

    public string|Option1 $shipping_cost;

    public string|ShippingDetailsOption1 $shipping_details;

    #[Length(max: 22)]
    public string $statement_descriptor;

    public string|TransferDataOption1 $transfer_data;
}
