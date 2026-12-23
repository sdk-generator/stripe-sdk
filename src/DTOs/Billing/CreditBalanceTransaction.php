<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{BillingCreditGrantsResourceBalanceCredit, BillingCreditGrantsResourceBalanceDebit};
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\Enums\Billing\CreditBalanceTransactionType;

final class CreditBalanceTransaction extends DTO
{
    #[Required]
    public int $created;

    public ?BillingCreditGrantsResourceBalanceCredit $credit;

    #[Required]
    public string|CreditGrant $credit_grant;

    public ?BillingCreditGrantsResourceBalanceDebit $debit;

    #[Required]
    public int $effective_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'billing.credit_balance_transaction';

    public string|TestClock|null $test_clock;

    public ?CreditBalanceTransactionType $type;
}
