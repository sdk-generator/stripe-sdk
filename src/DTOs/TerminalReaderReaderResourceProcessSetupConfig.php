<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceProcessSetupConfig extends DTO
{
    public bool $enable_customer_cancellation;
}
