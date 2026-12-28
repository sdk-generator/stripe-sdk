<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\Account\ExternalAccounts;
use \StripeSDK\Enums\AccountBusinessType;
use \StripeSDK\Enums\Account\Type;

final class Account extends DTO
{
    public ?AccountBusinessProfile $business_profile;

    public ?AccountBusinessType $business_type;

    public AccountCapabilities $capabilities;

    public bool $charges_enabled;

    public LegalEntityCompany $company;

    public AccountUnificationAccountController $controller;

    #[Length(max: 5000)]
    public string $country;

    public int $created;

    #[Length(max: 5000)]
    public string $default_currency;

    public bool $details_submitted;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    public ExternalAccounts $external_accounts;

    public AccountFutureRequirements $future_requirements;

    public ?AccountGroupMembership $groups;

    #[Required, Length(max: 5000)]
    public string $id;

    public Person $individual;

    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'account';

    public bool $payouts_enabled;

    public AccountRequirements $requirements;

    public ?AccountSettings $settings;

    public AccountTosAcceptance $tos_acceptance;

    public Type $type;
}
