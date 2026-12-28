<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceConfirmConfig extends DTO
{
    #[Length(max: 5000)]
    public string $return_url;
}
