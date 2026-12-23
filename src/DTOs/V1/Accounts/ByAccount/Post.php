<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\{
    BusinessProfile, Capabilities, Company, Documents, Groups, Individual, Settings, TosAcceptance
};
use \StripeSDK\Enums\V1\Accounts\ByAccount\PostBusinessType;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $account_token;

    public BusinessProfile $business_profile;

    public PostBusinessType $business_type;

    public Capabilities $capabilities;

    public Company $company;

    public string $default_currency;

    public Documents $documents;

    public string $email;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $external_account;

    public Groups $groups;

    public Individual $individual;

    public string|stdClass $metadata;

    public Settings $settings;

    public TosAcceptance $tos_acceptance;
}
