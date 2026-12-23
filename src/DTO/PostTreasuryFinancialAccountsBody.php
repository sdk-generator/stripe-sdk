<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTreasuryFinancialAccountsBody extends DTO
{
    public StringMap $expand;

    public PostTreasuryFinancialAccountsBodyFeatures $features;

    public StringMap $metadata;

    public string $nickname;

    public PostTreasuryFinancialAccountsBodyPlatformRestrictions $platform_restrictions;

    #[Required]
    public StringMap $supported_currencies;
}
