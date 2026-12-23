<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\{BillingDetails, UsBankAccount};
use \StripeSDK\Enums\Type48;

final class DestinationPaymentMethodData extends DTO
{
    public BillingDetails $billing_details;

    public string $financial_account;

    public StringMap $metadata;

    #[Required]
    public Type48 $type;

    public UsBankAccount $us_bank_account;
}
