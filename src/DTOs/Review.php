<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{ReviewClosedReason, ReviewOpenedReason};

final class Review extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $billing_zip;

    public string|Charge|null $charge;

    public ?ReviewClosedReason $closed_reason;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000), NullableField]
    public ?string $ip_address;

    public ?RadarReviewResourceLocation $ip_address_location;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'review';

    #[Required]
    public bool $open;

    #[Required]
    public ReviewOpenedReason $opened_reason;

    public string|PaymentIntent $payment_intent;

    #[Required, Length(max: 5000)]
    public string $reason;

    public ?RadarReviewResourceSession $session;
}
