<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData;

/**
 * subscription_data_invoice_settings_params
 */
final class InvoiceSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\InvoiceSettings\SettingsIssuerDTO $issuer;
}
