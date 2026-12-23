<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\RefundPayment;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\RefundPayment\Post\RefundPaymentConfig;

final class Post extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $charge;

    public StringMap $expand;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $payment_intent;

    public bool $refund_application_fee;

    public RefundPaymentConfig $refund_payment_config;

    public bool $reverse_transfer;
}
