<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\LinkAccountSessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BankConnectionsResourceLinkAccountSessionManualEntryMode;

final class ManualEntry extends DTO
{
    public BankConnectionsResourceLinkAccountSessionManualEntryMode $mode;
}
