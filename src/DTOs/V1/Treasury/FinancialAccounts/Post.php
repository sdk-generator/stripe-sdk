<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\{Features, PlatformRestrictions};

final class Post extends DTO
{
    public StringMap $expand;

    public Features $features;

    public StringMap $metadata;

    public string $nickname;

    public PlatformRestrictions $platform_restrictions;

    #[Required]
    public StringMap $supported_currencies;
}
