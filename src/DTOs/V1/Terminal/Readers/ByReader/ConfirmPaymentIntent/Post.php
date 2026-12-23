<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ConfirmPaymentIntent;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ConfirmPaymentIntent\Post\ConfirmConfig;

final class Post extends DTO
{
    public ConfirmConfig $confirm_config;

    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $payment_intent;
}
