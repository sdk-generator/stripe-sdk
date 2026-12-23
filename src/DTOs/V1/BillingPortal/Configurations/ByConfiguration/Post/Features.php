<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\{
    CustomerUpdate, InvoiceHistory, PaymentMethodUpdate, SubscriptionCancel, SubscriptionUpdate
};

final class Features extends DTO
{
    public CustomerUpdate $customer_update;

    public InvoiceHistory $invoice_history;

    public PaymentMethodUpdate $payment_method_update;

    public SubscriptionCancel $subscription_cancel;

    public SubscriptionUpdate $subscription_update;
}
