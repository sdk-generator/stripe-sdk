<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Tipping\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Integers;

final class Myr extends DTO
{
    public Integers $fixed_amounts;

    public Integers $percentages;

    public int $smart_tip_threshold;
}
