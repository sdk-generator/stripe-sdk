<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    BillingBillResourceInvoicingTaxesTaxArray, CreditNoteRefundArray, CreditNotesPretaxCreditAmountArray,
    DiscountsResourceDiscountAmountArray, StringMap
};
use \StripeSDK\DTOs\CreditNote\Lines;
use \StripeSDK\Enums\{CreditNoteReason, CreditNoteStatus, CreditNoteType};

final class CreditNote extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_shipping;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class), Required]
    public string|Customer|DeletedCustomer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public string|CustomerBalanceTransaction|null $customer_balance_transaction;

    #[Required]
    public int $discount_amount;

    #[Required]
    public DiscountsResourceDiscountAmountArray $discount_amounts;

    public ?int $effective_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public string|Invoice $invoice;

    #[Required]
    public Lines $lines;

    #[Required]
    public bool $livemode;

    #[Length(max: 5000), NullableField]
    public ?string $memo;

    public ?StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $number;

    #[Wire('object')]
    public const string OBJECT = 'credit_note';

    public ?int $out_of_band_amount;

    #[Required, Length(max: 5000)]
    public string $pdf;

    #[Required]
    public int $post_payment_amount;

    #[Required]
    public int $pre_payment_amount;

    #[Required]
    public CreditNotesPretaxCreditAmountArray $pretax_credit_amounts;

    public ?CreditNoteReason $reason;

    #[Required]
    public CreditNoteRefundArray $refunds;

    public ?InvoicesResourceShippingCost $shipping_cost;

    #[Required]
    public CreditNoteStatus $status;

    #[Required]
    public int $subtotal;

    public ?int $subtotal_excluding_tax;

    #[Required]
    public int $total;

    public ?int $total_excluding_tax;

    public ?BillingBillResourceInvoicingTaxesTaxArray $total_taxes;

    #[Required]
    public CreditNoteType $type;

    public ?int $voided_at;
}
