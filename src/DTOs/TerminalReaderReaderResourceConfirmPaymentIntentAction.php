<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceConfirmPaymentIntentAction extends DTO
{
    public TerminalReaderReaderResourceConfirmConfig $confirm_config;

    #[Required]
    public string|PaymentIntent $payment_intent;
}
