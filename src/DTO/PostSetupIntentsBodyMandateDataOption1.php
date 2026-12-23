<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSetupIntentsBodyMandateDataOption1 extends DTO
{
    #[Required]
    public PostSetupIntentsBodyMandateDataOption1CustomerAcceptance $customer_acceptance;
}
