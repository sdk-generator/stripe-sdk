<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTerminalReadersReaderConfirmPaymentIntentBodyConfirmConfig extends DTO
{
    public string $return_url;
}
