<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\{BillingDetails, UsBankAccount};
use \StripeSDK\Enums\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodDataType;

final class DestinationPaymentMethodData extends DTO
{
    public BillingDetails $billing_details;

    public string $financial_account;

    public StringMap $metadata;

    #[Required]
    public DestinationPaymentMethodDataType $type;

    public UsBankAccount $us_bank_account;
}
