<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post;

/**
 * features_updating_param
 *
 * Information about the features available in the portal.
 */
final class ByConfigurationFeaturesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\CustomerUpdateDTO $customer_update;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\InvoiceHistoryDTO $invoice_history;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\MethodUpdateDTO $payment_method_update;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionCancelDTO $subscription_cancel;
    public \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdateDTO $subscription_update;
}
