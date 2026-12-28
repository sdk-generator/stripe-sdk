<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BalanceSettingsResourceStartOfDay extends DTO
{
    #[Required]
    public int $hour;

    #[Required]
    public int $minutes;

    #[Required, Length(max: 5000)]
    public string $timezone;
}
