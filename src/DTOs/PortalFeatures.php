<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PortalFeatures extends DTO
{
    #[Required]
    public PortalCustomerUpdate $customer_update;

    #[Required]
    public PortalInvoiceList $invoice_history;

    #[Required]
    public PortalPaymentMethodUpdate $payment_method_update;

    #[Required]
    public PortalSubscriptionCancel $subscription_cancel;

    #[Required]
    public PortalSubscriptionUpdate $subscription_update;
}
