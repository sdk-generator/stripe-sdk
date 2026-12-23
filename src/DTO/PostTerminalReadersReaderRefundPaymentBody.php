<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalReadersReaderRefundPaymentBody extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $charge;

    public StringMap $expand;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $payment_intent;

    public bool $refund_application_fee;

    public PostTerminalReadersReaderRefundPaymentBodyRefundPaymentConfig $refund_payment_config;

    public bool $reverse_transfer;
}
