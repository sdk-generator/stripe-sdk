<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData;

/**
 * invoice_settings_params
 */
final class InvoiceSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\InvoiceSettings\SettingsIssuerDTO $issuer;
}
