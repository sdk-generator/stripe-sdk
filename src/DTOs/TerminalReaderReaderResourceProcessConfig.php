<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceProcessConfig extends DTO
{
    public bool $enable_customer_cancellation;

    #[Length(max: 5000)]
    public string $return_url;

    public bool $skip_tipping;

    public TerminalReaderReaderResourceTippingConfig $tipping;
}
