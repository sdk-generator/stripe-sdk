<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostBillingPortalConfigurationsBodyFeatures extends DTO
{
    public PostBillingPortalConfigurationsBodyFeaturesCustomerUpdate $customer_update;

    public PostBillingPortalConfigurationsBodyFeaturesInvoiceHistory $invoice_history;

    public PostBillingPortalConfigurationsBodyFeaturesPaymentMethodUpdate $payment_method_update;

    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionCancel $subscription_cancel;

    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdate $subscription_update;
}
