<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\LinkAccountSessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\LinkAccountSessions\Post\ManualEntryMode;

final class ManualEntry extends DTO
{
    public ManualEntryMode $mode;
}
