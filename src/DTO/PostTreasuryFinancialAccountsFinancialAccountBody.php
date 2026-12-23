<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTreasuryFinancialAccountsFinancialAccountBody extends DTO
{
    public StringMap $expand;

    public PostTreasuryFinancialAccountsFinancialAccountBodyFeatures $features;

    public PostTreasuryFinancialAccountsFinancialAccountBodyForwardingSettings $forwarding_settings;

    public StringMap $metadata;

    public string $nickname;

    public PostTreasuryFinancialAccountsFinancialAccountBodyPlatformRestrictions $platform_restrictions;
}
