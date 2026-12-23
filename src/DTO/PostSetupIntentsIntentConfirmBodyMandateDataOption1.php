<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentConfirmBodyMandateDataOption1 extends DTO
{
    #[Required]
    public PostSetupIntentsIntentConfirmBodyMandateDataOption1CustomerAcceptance $customer_acceptance;
}
