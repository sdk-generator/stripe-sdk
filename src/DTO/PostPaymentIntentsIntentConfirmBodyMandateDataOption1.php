<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyMandateDataOption1 extends DTO
{
    #[Required]
    public PostPaymentIntentsIntentConfirmBodyMandateDataOption1CustomerAcceptance $customer_acceptance;
}
