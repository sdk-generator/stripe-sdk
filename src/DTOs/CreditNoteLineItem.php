<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    CreditNoteLineItemDiscountAmounts, CreditNoteLineItemPretaxCreditAmounts, CreditNoteLineItemTaxRates,
    CreditNoteLineItemTaxes, StringMap
};
use \StripeSDK\Enums\CreditNoteLineItemType;

final class CreditNoteLineItem extends DTO
{
    #[Required]
    public int $amount;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public int $discount_amount;

    #[Required]
    public CreditNoteLineItemDiscountAmounts $discount_amounts;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000)]
    public string $invoice_line_item;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'credit_note_line_item';

    #[Required]
    public CreditNoteLineItemPretaxCreditAmounts $pretax_credit_amounts;

    public ?int $quantity;

    #[Required]
    public CreditNoteLineItemTaxRates $tax_rates;

    public ?CreditNoteLineItemTaxes $taxes;

    #[Required]
    public CreditNoteLineItemType $type;

    public ?int $unit_amount;

    public ?string $unit_amount_decimal;
}
