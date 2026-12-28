<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{StringMap, Strings, TreasuryFinancialAccountsResourceFinancialAddressArray};
use \StripeSDK\Collections\Treasury\FinancialAccount\{ActiveFeatures, PendingFeatures, RestrictedFeatures};
use \StripeSDK\DTOs\{
    TreasuryFinancialAccountsResourceBalance, TreasuryFinancialAccountsResourcePlatformRestrictions,
    TreasuryFinancialAccountsResourceStatusDetails
};
use \StripeSDK\Enums\FinancialAccountStatus;

final class FinancialAccount extends DTO
{
    public ActiveFeatures $active_features;

    #[Required]
    public TreasuryFinancialAccountsResourceBalance $balance;

    #[Required, Length(max: 5000)]
    public string $country;

    #[Required]
    public int $created;

    public FinancialAccountFeatures $features;

    #[Required]
    public TreasuryFinancialAccountsResourceFinancialAddressArray $financial_addresses;

    #[Required, Length(max: 5000)]
    public string $id;

    public bool $is_default;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $nickname;

    #[Wire('object')]
    public const string OBJECT = 'treasury.financial_account';

    public PendingFeatures $pending_features;

    public ?TreasuryFinancialAccountsResourcePlatformRestrictions $platform_restrictions;

    public RestrictedFeatures $restricted_features;

    #[Required]
    public FinancialAccountStatus $status;

    #[Required]
    public TreasuryFinancialAccountsResourceStatusDetails $status_details;

    #[Required]
    public Strings $supported_currencies;
}
