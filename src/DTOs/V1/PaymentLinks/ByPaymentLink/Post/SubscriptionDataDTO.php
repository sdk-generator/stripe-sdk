<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

/**
 * subscription_data_update_params
 *
 * When creating a subscription, the specified configuration data will be used. There must be at least one line item with a recurring price to use `subscription_data`.
 */
final class SubscriptionDataDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\InvoiceSettingsDTO $invoice_settings;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\DataMetadataDTO $metadata;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\PeriodDaysDTO $trial_period_days;
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\TrialSettingsDTO $trial_settings;
}
