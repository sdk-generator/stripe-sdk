<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsBlik extends DTO
{
    #[Length(max: 5000)]
    public string $code;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsBlikMandateOptions $mandate_options;
}
