<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AccountHolderType, AccountType4, ObjectModel2};

final class PostAccountsAccountExternalAccountsBodyBankAccountOption1 extends DTO
{
    #[Length(max: 5000)]
    public string $account_holder_name;

    #[Length(max: 5000)]
    public AccountHolderType $account_holder_type;

    #[Required, Length(max: 5000)]
    public string $account_number;

    #[Length(max: 5000)]
    public AccountType4 $account_type;

    #[Required, Length(max: 5000)]
    public string $country;

    public string $currency;

    public PostAccountsAccountExternalAccountsBodyBankAccountOption1Documents $documents;

    #[Length(max: 5000)]
    public ObjectModel2 $object;

    #[Length(max: 5000)]
    public string $routing_number;
}
