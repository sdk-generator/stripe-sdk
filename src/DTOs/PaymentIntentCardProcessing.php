<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentIntentCardProcessing extends DTO
{
    public PaymentIntentProcessingCustomerNotification $customer_notification;
}
