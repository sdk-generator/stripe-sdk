<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceCollectConfig extends DTO
{
    public bool $enable_customer_cancellation;

    public bool $skip_tipping;

    public TerminalReaderReaderResourceTippingConfig $tipping;
}
