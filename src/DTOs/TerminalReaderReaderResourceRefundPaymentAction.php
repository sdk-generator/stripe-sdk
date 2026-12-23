<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\TerminalReaderReaderResourceRefundPaymentActionReason;

final class TerminalReaderReaderResourceRefundPaymentAction extends DTO
{
    public int $amount;

    public string|Charge $charge;

    public StringMap $metadata;

    public string|PaymentIntent $payment_intent;

    public TerminalReaderReaderResourceRefundPaymentActionReason $reason;

    public string|Refund $refund;

    public bool $refund_application_fee;

    public TerminalReaderReaderResourceRefundPaymentConfig $refund_payment_config;

    public bool $reverse_transfer;
}
