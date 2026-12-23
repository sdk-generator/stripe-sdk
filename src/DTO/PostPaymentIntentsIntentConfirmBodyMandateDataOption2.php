<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyMandateDataOption2 extends DTO
{
    #[Required]
    public PostPaymentIntentsIntentConfirmBodyMandateDataOption2CustomerAcceptance $customer_acceptance;
}
