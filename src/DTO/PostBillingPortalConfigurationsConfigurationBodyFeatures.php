<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostBillingPortalConfigurationsConfigurationBodyFeatures extends DTO
{
    public PostBillingPortalConfigurationsConfigurationBodyFeaturesCustomerUpdate $customer_update;

    public PostBillingPortalConfigurationsConfigurationBodyFeaturesInvoiceHistory $invoice_history;

    public PostBillingPortalConfigurationsConfigurationBodyFeaturesPaymentMethodUpdate $payment_method_update;

    public PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionCancel $subscription_cancel;

    public PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdate $subscription_update;
}
