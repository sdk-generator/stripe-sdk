<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\Billing\CreditBalanceTransaction;
use \StripeSDK\Enums\CreditNotesPretaxCreditAmountType;

final class CreditNotesPretaxCreditAmount extends DTO
{
    #[Required]
    public int $amount;

    public string|CreditBalanceTransaction $credit_balance_transaction;

    #[Discriminator('deleted', ['true' => DeletedDiscount::class], whenMissing: Discount::class)]
    public string|Discount|DeletedDiscount $discount;

    #[Required]
    public CreditNotesPretaxCreditAmountType $type;
}
