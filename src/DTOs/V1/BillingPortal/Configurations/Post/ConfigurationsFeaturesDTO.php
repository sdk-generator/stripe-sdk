<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post;

/**
 * features_creation_param
 *
 * Information about the features available in the portal.
 */
final class ConfigurationsFeaturesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\CustomerUpdateDTO $customer_update;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\InvoiceHistoryDTO $invoice_history;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\MethodUpdateDTO $payment_method_update;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionCancelDTO $subscription_cancel;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdateDTO $subscription_update;
}
