<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AccountHolderType, AccountType};

final class UsBankAccount extends DTO
{
    public AccountHolderType $account_holder_type;

    #[Length(max: 5000)]
    public string $account_number;

    public AccountType $account_type;

    #[Length(max: 5000)]
    public string $financial_connections_account;

    #[Length(max: 5000)]
    public string $routing_number;
}
