<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BankConnectionsResourceLinkAccountSessionManualEntryMode;

final class BankConnectionsResourceLinkAccountSessionManualEntry extends DTO
{
    public BankConnectionsResourceLinkAccountSessionManualEntryMode $mode;
}
