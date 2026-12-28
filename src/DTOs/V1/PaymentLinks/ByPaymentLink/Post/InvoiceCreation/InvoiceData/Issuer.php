<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreation\InvoiceData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ConnectAccountReferenceType;

final class Issuer extends DTO
{
    public string $account;

    #[Required]
    public ConnectAccountReferenceType $type;
}
