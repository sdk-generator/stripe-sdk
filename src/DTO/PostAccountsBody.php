<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{BusinessType, Type100};

final class PostAccountsBody extends DTO
{
    #[Length(max: 5000)]
    public string $account_token;

    public string|PostAccountsBodyBankAccountOption1 $bank_account;

    public PostAccountsBodyBusinessProfile $business_profile;

    public BusinessType $business_type;

    public PostAccountsBodyCapabilities $capabilities;

    public PostAccountsBodyCompany $company;

    public PostAccountsBodyController $controller;

    #[Length(max: 5000)]
    public string $country;

    public string $default_currency;

    public PostAccountsBodyDocuments $documents;

    public string $email;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $external_account;

    public PostAccountsBodyGroups $groups;

    public PostAccountsBodyIndividual $individual;

    public string|stdClass $metadata;

    public PostAccountsBodySettings $settings;

    public PostAccountsBodyTosAcceptance $tos_acceptance;

    public Type100 $type;
}
