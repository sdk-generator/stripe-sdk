<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ConfirmPaymentIntent\Post;

use \SDKRuntime\Models\DTO;

final class ConfirmConfig extends DTO
{
    public string $return_url;
}
