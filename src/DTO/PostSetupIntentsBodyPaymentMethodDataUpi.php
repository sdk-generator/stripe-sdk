<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsBodyPaymentMethodDataUpi extends DTO
{
    public PostSetupIntentsBodyPaymentMethodDataUpiMandateOptions $mandate_options;
}
