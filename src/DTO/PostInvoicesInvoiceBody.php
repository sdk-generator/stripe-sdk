<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoicesInvoiceBodyCustomFields, PostInvoicesInvoiceBodyDiscounts, StringMap};
use \StripeSDK\Enums\CollectionMethod;

final class PostInvoicesInvoiceBody extends DTO
{
    public StringMap|string $account_tax_ids;

    public int $application_fee_amount;

    public bool $auto_advance;

    public PostInvoicesInvoiceBodyAutomaticTax $automatic_tax;

    public int $automatically_finalizes_at;

    public CollectionMethod $collection_method;

    public PostInvoicesInvoiceBodyCustomFields|string $custom_fields;

    public int $days_until_due;

    #[Length(max: 5000)]
    public string $default_payment_method;

    public string $default_source;

    public StringMap|string $default_tax_rates;

    #[Length(max: 1500)]
    public string $description;

    public PostInvoicesInvoiceBodyDiscounts|string $discounts;

    public int $due_date;

    public int|string $effective_at;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $footer;

    public PostInvoicesInvoiceBodyIssuer $issuer;

    public string|stdClass $metadata;

    public string $number;

    public string $on_behalf_of;

    public PostInvoicesInvoiceBodyPaymentSettings $payment_settings;

    public PostInvoicesInvoiceBodyRendering $rendering;

    public string|PostInvoicesInvoiceBodyShippingCostOption1 $shipping_cost;

    public string|PostInvoicesInvoiceBodyShippingDetailsOption1 $shipping_details;

    #[Length(max: 22)]
    public string $statement_descriptor;

    public string|PostInvoicesInvoiceBodyTransferDataOption1 $transfer_data;
}
