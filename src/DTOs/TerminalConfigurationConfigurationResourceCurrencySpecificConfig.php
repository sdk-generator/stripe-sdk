<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Integers;

final class TerminalConfigurationConfigurationResourceCurrencySpecificConfig extends DTO
{
    public ?Integers $fixed_amounts;

    public ?Integers $percentages;

    public int $smart_tip_threshold;
}
