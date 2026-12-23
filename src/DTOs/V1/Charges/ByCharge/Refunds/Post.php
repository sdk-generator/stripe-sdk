<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Refunds;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{Origin, Reason13};

final class Post extends DTO
{
    public int $amount;

    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    public StringMap $expand;

    public string $instructions_email;

    public string|stdClass $metadata;

    public Origin $origin;

    #[Length(max: 5000)]
    public string $payment_intent;

    #[Length(max: 5000)]
    public Reason13 $reason;

    public bool $refund_application_fee;

    public bool $reverse_transfer;
}
