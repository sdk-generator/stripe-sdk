<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Mode;

final class BankConnectionsResourceLinkAccountSessionManualEntry extends DTO
{
    public Mode $mode;
}
