<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceCollectPaymentMethodAction extends DTO
{
    public TerminalReaderReaderResourceCollectConfig $collect_config;

    #[Required]
    public string|PaymentIntent $payment_intent;

    public PaymentMethod $payment_method;
}
