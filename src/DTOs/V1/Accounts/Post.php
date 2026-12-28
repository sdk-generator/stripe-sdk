<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\Post\{
    BusinessProfile, Capabilities, Company, Controller, Documents, Groups, Individual, Settings, TosAcceptance
};
use \StripeSDK\DTOs\V1\Accounts\Post\BankAccount\Option1;
use \StripeSDK\Enums\AccountBusinessType;
use \StripeSDK\Enums\V1\Accounts\PostType;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $account_token;

    public string|Option1 $bank_account;

    public BusinessProfile $business_profile;

    public AccountBusinessType $business_type;

    public Capabilities $capabilities;

    public Company $company;

    public Controller $controller;

    #[Length(max: 5000)]
    public string $country;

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

    public PostType $type;
}
