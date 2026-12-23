<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentIntentCardProcessing extends DTO
{
    public PaymentIntentProcessingCustomerNotification $customer_notification;
}
