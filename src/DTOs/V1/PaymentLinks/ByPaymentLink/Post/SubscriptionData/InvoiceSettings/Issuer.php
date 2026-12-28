<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\InvoiceSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ConnectAccountReferenceType;

final class Issuer extends DTO
{
    public string $account;

    #[Required]
    public ConnectAccountReferenceType $type;
}
