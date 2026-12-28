<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Post\BankAccount;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Post\BankAccount\Option1\Documents;
use \StripeSDK\Enums\InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType;
use \StripeSDK\Enums\V1\Accounts\ByAccount\BankAccounts\ById\PostAccountType;
use \StripeSDK\Enums\V1\Accounts\ByAccount\BankAccounts\Post\BankAccount\Option1ObjectModel;

final class Option1 extends DTO
{
    #[Length(max: 5000)]
    public string $account_holder_name;

    #[Length(max: 5000)]
    public InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    #[Required, Length(max: 5000)]
    public string $account_number;

    #[Length(max: 5000)]
    public PostAccountType $account_type;

    #[Required, Length(max: 5000)]
    public string $country;

    public string $currency;

    public Documents $documents;

    #[Length(max: 5000)]
    public Option1ObjectModel $object;

    #[Length(max: 5000)]
    public string $routing_number;
}
