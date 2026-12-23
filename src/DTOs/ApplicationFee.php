<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\ApplicationFee\Refunds;

final class ApplicationFee extends DTO
{
    #[Required]
    public string|Account $account;

    #[Required]
    public int $amount;

    #[Required]
    public int $amount_refunded;

    #[Required]
    public string|Application $application;

    public string|BalanceTransaction|null $balance_transaction;

    #[Required]
    public string|Charge $charge;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public ?PlatformEarningFeeSource $fee_source;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'application_fee';

    public string|Charge|null $originating_transaction;

    #[Required]
    public bool $refunded;

    #[Required]
    public Refunds $refunds;
}
