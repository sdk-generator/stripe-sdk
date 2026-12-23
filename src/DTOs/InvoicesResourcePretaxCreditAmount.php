<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\Billing\CreditBalanceTransaction;
use \StripeSDK\Enums\InvoicesResourcePretaxCreditAmountType;

final class InvoicesResourcePretaxCreditAmount extends DTO
{
    #[Required]
    public int $amount;

    public string|CreditBalanceTransaction|null $credit_balance_transaction;

    #[Discriminator('deleted', ['true' => DeletedDiscount::class], whenMissing: Discount::class)]
    public string|Discount|DeletedDiscount $discount;

    #[Required]
    public InvoicesResourcePretaxCreditAmountType $type;
}
