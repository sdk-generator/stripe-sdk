<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\InvoiceSettings\Issuer;

final class InvoiceSettings extends DTO
{
    public Issuer $issuer;
}
