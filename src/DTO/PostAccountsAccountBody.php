<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\BusinessType;

final class PostAccountsAccountBody extends DTO
{
    #[Length(max: 5000)]
    public string $account_token;

    public PostAccountsAccountBodyBusinessProfile $business_profile;

    public BusinessType $business_type;

    public PostAccountsAccountBodyCapabilities $capabilities;

    public PostAccountsAccountBodyCompany $company;

    public string $default_currency;

    public PostAccountsAccountBodyDocuments $documents;

    public string $email;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $external_account;

    public PostAccountsAccountBodyGroups $groups;

    public PostAccountsAccountBodyIndividual $individual;

    public string|stdClass $metadata;

    public PostAccountsAccountBodySettings $settings;

    public PostAccountsAccountBodyTosAcceptance $tos_acceptance;
}
