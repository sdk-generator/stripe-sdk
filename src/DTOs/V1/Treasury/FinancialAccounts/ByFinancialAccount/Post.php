<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\{
    Features, ForwardingSettings, PlatformRestrictions
};

final class Post extends DTO
{
    public StringMap $expand;

    public Features $features;

    public ForwardingSettings $forwarding_settings;

    public StringMap $metadata;

    public string $nickname;

    public PlatformRestrictions $platform_restrictions;
}
