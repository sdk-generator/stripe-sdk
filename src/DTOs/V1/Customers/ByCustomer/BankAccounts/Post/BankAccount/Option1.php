<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\Post\BankAccount;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{BankAccountObjectModel, InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType};

final class Option1 extends DTO
{
    #[Length(max: 5000)]
    public string $account_holder_name;

    #[Length(max: 5000)]
    public InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    #[Required, Length(max: 5000)]
    public string $account_number;

    #[Required, Length(max: 5000)]
    public string $country;

    public string $currency;

    #[Length(max: 5000)]
    public BankAccountObjectModel $object;

    #[Length(max: 5000)]
    public string $routing_number;
}
