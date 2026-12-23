<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsBodyPaymentMethodOptionsPix extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsPixMandateOptions $mandate_options;
}
