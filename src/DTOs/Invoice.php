<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    BillingBillResourceInvoicingTaxesTaxArray, DiscountsResourceDiscountAmountArray, InvoiceSettingCustomFieldArray,
    InvoicesResourceInvoiceTaxIdArray, InvoicesResourcePretaxCreditAmountArray, StringMap, TaxRateArray
};
use \StripeSDK\Collections\Invoice\{AccountTaxIds, Discounts};
use \StripeSDK\DTOs\Invoice\{Lines, Payments};
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\Enums\{InvoiceBillingReason, InvoiceCollectionMethod, InvoiceCustomerTaxExempt, InvoiceStatus};

final class Invoice extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $account_country;

    #[Length(max: 5000), NullableField]
    public ?string $account_name;

    public ?AccountTaxIds $account_tax_ids;

    #[Required]
    public int $amount_due;

    #[Required]
    public int $amount_overpaid;

    #[Required]
    public int $amount_paid;

    #[Required]
    public int $amount_paid_off_stripe;

    #[Required]
    public int $amount_remaining;

    #[Required]
    public int $amount_shipping;

    #[Discriminator('deleted', ['true' => DeletedApplication::class], whenMissing: Application::class)]
    public string|Application|DeletedApplication|null $application;

    #[Required]
    public int $attempt_count;

    #[Required]
    public bool $attempted;

    #[Required]
    public bool $auto_advance;

    #[Required]
    public AutomaticTax $automatic_tax;

    public ?int $automatically_finalizes_at;

    public ?InvoiceBillingReason $billing_reason;

    #[Required]
    public InvoiceCollectionMethod $collection_method;

    public ?InvoicesResourceConfirmationSecret $confirmation_secret;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public ?InvoiceSettingCustomFieldArray $custom_fields;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class), Required]
    public string|Customer|DeletedCustomer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public ?Address $customer_address;

    #[Length(max: 5000), NullableField]
    public ?string $customer_email;

    #[Length(max: 5000), NullableField]
    public ?string $customer_name;

    #[Length(max: 5000), NullableField]
    public ?string $customer_phone;

    public ?Shipping $customer_shipping;

    public ?InvoiceCustomerTaxExempt $customer_tax_exempt;

    public ?InvoicesResourceInvoiceTaxIdArray $customer_tax_ids;

    public string|PaymentMethod|null $default_payment_method;

    #[Discriminator('object')]
    public string|BankAccount|Card|Source|null $default_source;

    #[Required]
    public TaxRateArray $default_tax_rates;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public Discounts $discounts;

    public ?int $due_date;

    public ?int $effective_at;

    public ?int $ending_balance;

    #[Length(max: 5000), NullableField]
    public ?string $footer;

    public ?InvoicesResourceFromInvoice $from_invoice;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_invoice_url;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000), NullableField]
    public ?string $invoice_pdf;

    #[Required]
    public ConnectAccountReference $issuer;

    public ?ApiErrors $last_finalization_error;

    public string|Invoice|null $latest_revision;

    #[Required]
    public Lines $lines;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    public ?int $next_payment_attempt;

    #[Length(max: 5000), NullableField]
    public ?string $number;

    #[Wire('object')]
    public const string OBJECT = 'invoice';

    public string|Account|null $on_behalf_of;

    public ?BillingBillResourceInvoicingParentsInvoiceParent $parent;

    #[Required]
    public InvoicesPaymentSettings $payment_settings;

    public Payments $payments;

    #[Required]
    public int $period_end;

    #[Required]
    public int $period_start;

    #[Required]
    public int $post_payment_credit_notes_amount;

    #[Required]
    public int $pre_payment_credit_notes_amount;

    #[Length(max: 5000), NullableField]
    public ?string $receipt_number;

    public ?InvoicesResourceInvoiceRendering $rendering;

    public ?InvoicesResourceShippingCost $shipping_cost;

    public ?Shipping $shipping_details;

    #[Required]
    public int $starting_balance;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    public ?InvoiceStatus $status;

    public InvoicesResourceStatusDetails $status_details;

    #[Required]
    public InvoicesResourceStatusTransitions $status_transitions;

    #[Required]
    public int $subtotal;

    public ?int $subtotal_excluding_tax;

    public string|TestClock|null $test_clock;

    public InvoiceThresholdReason $threshold_reason;

    #[Required]
    public int $total;

    public ?DiscountsResourceDiscountAmountArray $total_discount_amounts;

    public ?int $total_excluding_tax;

    public ?InvoicesResourcePretaxCreditAmountArray $total_pretax_credit_amounts;

    public ?BillingBillResourceInvoicingTaxesTaxArray $total_taxes;

    public ?int $webhooks_delivered_at;
}
