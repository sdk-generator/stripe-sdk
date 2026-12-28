<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Invoices\Post\{CustomFields, Discounts};
use \StripeSDK\DTOs\V1\Invoices\Post\{
    AutomaticTax, FromInvoice, Issuer, PaymentSettings, Rendering, ShippingCost, ShippingDetails, TransferData
};
use \StripeSDK\Enums\InvoiceCollectionMethod;
use \StripeSDK\Enums\V1\Invoices\PostPendingInvoiceItemsBehavior;

final class Post extends DTO
{
    public StringMap|string $account_tax_ids;

    public int $application_fee_amount;

    public bool $auto_advance;

    public AutomaticTax $automatic_tax;

    public int $automatically_finalizes_at;

    public InvoiceCollectionMethod $collection_method;

    public string $currency;

    public CustomFields|string $custom_fields;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public int $days_until_due;

    #[Length(max: 5000)]
    public string $default_payment_method;

    #[Length(max: 5000)]
    public string $default_source;

    public StringMap $default_tax_rates;

    #[Length(max: 1500)]
    public string $description;

    public Discounts|string $discounts;

    public int $due_date;

    public int $effective_at;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $footer;

    public FromInvoice $from_invoice;

    public Issuer $issuer;

    public string|stdClass $metadata;

    #[Length(max: 26)]
    public string $number;

    public string $on_behalf_of;

    public PaymentSettings $payment_settings;

    public PostPendingInvoiceItemsBehavior $pending_invoice_items_behavior;

    public Rendering $rendering;

    public ShippingCost $shipping_cost;

    public ShippingDetails $shipping_details;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 5000)]
    public string $subscription;

    public TransferData $transfer_data;
}
