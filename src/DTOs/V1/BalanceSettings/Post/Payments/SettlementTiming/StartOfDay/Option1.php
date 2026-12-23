<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\SettlementTiming\StartOfDay;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    public int $hour;

    public int $minutes;

    #[Length(max: 5000)]
    public string $timezone;
}
