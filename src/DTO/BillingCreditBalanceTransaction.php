<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type11;

final class BillingCreditBalanceTransaction extends DTO
{
    #[Required]
    public int $created;

    public ?BillingCreditGrantsResourceBalanceCredit $credit;

    #[Required]
    public string|BillingCreditGrant $credit_grant;

    public ?BillingCreditGrantsResourceBalanceDebit $debit;

    #[Required]
    public int $effective_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'billing.credit_balance_transaction';

    public string|TestHelpersTestClock|null $test_clock;

    public ?Type11 $type;
}
