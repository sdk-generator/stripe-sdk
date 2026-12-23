<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyMandateDataOption2CustomerAcceptance extends DTO
{
    #[Required]
    public PostPaymentIntentsIntentConfirmBodyMandateDataOption2CustomerAcceptanceOnline $online;

    #[Wire('type')]
    public const string TYPE = 'online';
}
