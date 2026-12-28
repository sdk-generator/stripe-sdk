<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class BalanceSettings extends DTO
{
    #[Wire('object')]
    public const string OBJECT = 'balance_settings';

    #[Required]
    public BalanceSettingsResourcePayments $payments;
}
