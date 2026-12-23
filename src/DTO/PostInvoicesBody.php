<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoicesBodyCustomFields, PostInvoicesBodyDiscounts, StringMap};
use \StripeSDK\Enums\{CollectionMethod, PendingInvoiceItemsBehavior};

final class PostInvoicesBody extends DTO
{
    public StringMap|string $account_tax_ids;

    public int $application_fee_amount;

    public bool $auto_advance;

    public PostInvoicesBodyAutomaticTax $automatic_tax;

    public int $automatically_finalizes_at;

    public CollectionMethod $collection_method;

    public string $currency;

    public PostInvoicesBodyCustomFields|string $custom_fields;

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

    public PostInvoicesBodyDiscounts|string $discounts;

    public int $due_date;

    public int $effective_at;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $footer;

    public PostInvoicesBodyFromInvoice $from_invoice;

    public PostInvoicesBodyIssuer $issuer;

    public string|stdClass $metadata;

    #[Length(max: 26)]
    public string $number;

    public string $on_behalf_of;

    public PostInvoicesBodyPaymentSettings $payment_settings;

    public PendingInvoiceItemsBehavior $pending_invoice_items_behavior;

    public PostInvoicesBodyRendering $rendering;

    public PostInvoicesBodyShippingCost $shipping_cost;

    public PostInvoicesBodyShippingDetails $shipping_details;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 5000)]
    public string $subscription;

    public PostInvoicesBodyTransferData $transfer_data;
}
