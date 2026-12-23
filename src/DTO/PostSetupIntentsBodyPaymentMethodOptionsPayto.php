<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsBodyPaymentMethodOptionsPayto extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsPaytoMandateOptions $mandate_options;
}
