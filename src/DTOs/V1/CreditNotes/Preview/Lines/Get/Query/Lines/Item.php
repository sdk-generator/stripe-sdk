<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Lines;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\CreditNotes\Preview\Lines\Get\Query\Lines\Item\TaxAmounts;
use \StripeSDK\Enums\CreditNoteLineItemType;

final class Item extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    #[Length(max: 5000)]
    public string $invoice_line_item;

    public StringMap $metadata;

    public int $quantity;

    public TaxAmounts|string $tax_amounts;

    public StringMap|string $tax_rates;

    #[Required]
    public CreditNoteLineItemType $type;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
