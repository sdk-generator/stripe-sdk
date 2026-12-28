<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Close;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Close\Post\ForwardingSettings;

final class Post extends DTO
{
    public StringMap $expand;

    public ForwardingSettings $forwarding_settings;
}
