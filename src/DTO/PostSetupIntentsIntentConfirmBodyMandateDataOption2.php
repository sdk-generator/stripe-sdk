<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentConfirmBodyMandateDataOption2 extends DTO
{
    #[Required]
    public PostSetupIntentsIntentConfirmBodyMandateDataOption2CustomerAcceptance $customer_acceptance;
}
