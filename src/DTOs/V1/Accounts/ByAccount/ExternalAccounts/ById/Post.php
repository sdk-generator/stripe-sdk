<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\ById;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\ById\Post\Documents;
use \StripeSDK\Enums\{AccountHolderType2, AccountType4};

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $account_holder_name;

    #[Length(max: 5000)]
    public AccountHolderType2 $account_holder_type;

    #[Length(max: 5000)]
    public AccountType4 $account_type;

    #[Length(max: 5000)]
    public string $address_city;

    #[Length(max: 5000)]
    public string $address_country;

    #[Length(max: 5000)]
    public string $address_line1;

    #[Length(max: 5000)]
    public string $address_line2;

    #[Length(max: 5000)]
    public string $address_state;

    #[Length(max: 5000)]
    public string $address_zip;

    public bool $default_for_currency;

    public Documents $documents;

    #[Length(max: 5000)]
    public string $exp_month;

    #[Length(max: 5000)]
    public string $exp_year;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $name;
}
