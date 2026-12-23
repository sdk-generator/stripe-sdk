<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Radar;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{Charge, PaymentIntent};

final class EarlyFraudWarning extends DTO
{
    #[Required]
    public bool $actionable;

    #[Required]
    public string|Charge $charge;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $fraud_type;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'radar.early_fraud_warning';

    public string|PaymentIntent $payment_intent;
}
