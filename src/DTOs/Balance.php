<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{BalanceAvailable, BalanceConnectReserved, BalanceInstantAvailable, BalancePending};

final class Balance extends DTO
{
    #[Required]
    public BalanceAvailable $available;

    public BalanceConnectReserved $connect_reserved;

    public BalanceInstantAvailable $instant_available;

    public BalanceDetail $issuing;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'balance';

    #[Required]
    public BalancePending $pending;

    public BalanceDetailUngated $refund_and_dispute_prefunding;
}
