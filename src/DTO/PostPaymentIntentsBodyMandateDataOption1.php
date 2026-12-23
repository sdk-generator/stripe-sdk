<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyMandateDataOption1 extends DTO
{
    #[Required]
    public PostPaymentIntentsBodyMandateDataOption1CustomerAcceptance $customer_acceptance;
}
