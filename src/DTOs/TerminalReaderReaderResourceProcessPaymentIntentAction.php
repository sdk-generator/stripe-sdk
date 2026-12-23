<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceProcessPaymentIntentAction extends DTO
{
    #[Required]
    public string|PaymentIntent $payment_intent;

    public TerminalReaderReaderResourceProcessConfig $process_config;
}
