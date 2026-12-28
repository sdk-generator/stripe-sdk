<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType,
    InboundTransfersPaymentMethodDetailsUsBankAccountAccountType
};

final class UsBankAccount extends DTO
{
    public InboundTransfersPaymentMethodDetailsUsBankAccountAccountHolderType $account_holder_type;

    #[Length(max: 5000)]
    public string $account_number;

    public InboundTransfersPaymentMethodDetailsUsBankAccountAccountType $account_type;

    #[Length(max: 5000)]
    public string $financial_connections_account;

    #[Length(max: 5000)]
    public string $routing_number;
}
