<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{BalanceAmountArray, BalanceAmountNetArray};

final class Balance extends DTO
{
    #[Required]
    public BalanceAmountArray $available;

    public BalanceAmountArray $connect_reserved;

    public BalanceAmountNetArray $instant_available;

    public BalanceDetail $issuing;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'balance';

    #[Required]
    public BalanceAmountArray $pending;

    public BalanceDetailUngated $refund_and_dispute_prefunding;
}
