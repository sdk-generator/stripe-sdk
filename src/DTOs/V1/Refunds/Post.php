<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Refunds;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\TerminalReaderReaderResourceRefundPaymentActionReason;
use \StripeSDK\Enums\V1\Charges\ByCharge\Refunds\PostOrigin;

final class Post extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $charge;

    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    public StringMap $expand;

    public string $instructions_email;

    public string|stdClass $metadata;

    public PostOrigin $origin;

    #[Length(max: 5000)]
    public string $payment_intent;

    #[Length(max: 5000)]
    public TerminalReaderReaderResourceRefundPaymentActionReason $reason;

    public bool $refund_application_fee;

    public bool $reverse_transfer;
}
