<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\FinancialConnections\Sessions\Post\ManualEntryMode;

final class ManualEntry extends DTO
{
    public ManualEntryMode $mode;
}
