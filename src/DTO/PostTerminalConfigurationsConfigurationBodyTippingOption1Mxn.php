<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Integers;

final class PostTerminalConfigurationsConfigurationBodyTippingOption1Mxn extends DTO
{
    public Integers $fixed_amounts;

    public Integers $percentages;

    public int $smart_tip_threshold;
}
