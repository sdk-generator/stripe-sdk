<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CreditNotes\Post\Lines;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCreditNotesBodyLinesItemTaxAmounts, StringMap};
use \StripeSDK\Enums\V1\CreditNotes\Post\Lines\ItemType;

final class Item extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    #[Length(max: 5000)]
    public string $invoice_line_item;

    public StringMap $metadata;

    public int $quantity;

    public PostCreditNotesBodyLinesItemTaxAmounts|string $tax_amounts;

    public StringMap|string $tax_rates;

    #[Required]
    public ItemType $type;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
