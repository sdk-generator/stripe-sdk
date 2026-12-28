<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Tax;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\TaxProductResourceTaxTransactionLineItemResourceReversal;
use \StripeSDK\Enums\BillingBillResourceInvoicingTaxesTaxTaxBehavior;
use \StripeSDK\Enums\Tax\TransactionType;

final class TransactionLineItem extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_tax;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'tax.transaction_line_item';

    #[Length(max: 5000), NullableField]
    public ?string $product;

    #[Required]
    public int $quantity;

    #[Required, Length(max: 5000)]
    public string $reference;

    public ?TaxProductResourceTaxTransactionLineItemResourceReversal $reversal;

    #[Required]
    public BillingBillResourceInvoicingTaxesTaxTaxBehavior $tax_behavior;

    #[Required, Length(max: 5000)]
    public string $tax_code;

    #[Required]
    public TransactionType $type;
}
