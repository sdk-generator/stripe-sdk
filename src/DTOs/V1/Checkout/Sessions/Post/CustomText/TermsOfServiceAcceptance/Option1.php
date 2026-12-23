<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\CustomText\TermsOfServiceAcceptance;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required, Length(max: 1200)]
    public string $message;
}
