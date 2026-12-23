<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type22;

final class CreditNotesPretaxCreditAmount extends DTO
{
    #[Required]
    public int $amount;

    public string|BillingCreditBalanceTransaction $credit_balance_transaction;

    #[Discriminator('deleted', ['true' => DeletedDiscount::class], whenMissing: Discount::class)]
    public string|Discount|DeletedDiscount $discount;

    #[Required]
    public Type22 $type;
}
