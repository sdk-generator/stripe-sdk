<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\AfterCompletion;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class HostedConfirmation extends DTO
{
    #[Length(max: 500)]
    public string $custom_message;
}
