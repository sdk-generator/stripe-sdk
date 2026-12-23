<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\ConfirmationTokenSetupFutureUsage;

final class ConfirmationToken extends DTO
{
    #[Required]
    public int $created;

    public ?int $expires_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?ConfirmationTokensResourceMandateData $mandate_data;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'confirmation_token';

    #[Length(max: 5000), NullableField]
    public ?string $payment_intent;

    public ?ConfirmationTokensResourcePaymentMethodOptions $payment_method_options;

    public ?ConfirmationTokensResourcePaymentMethodPreview $payment_method_preview;

    #[Length(max: 5000), NullableField]
    public ?string $return_url;

    public ?ConfirmationTokenSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000), NullableField]
    public ?string $setup_intent;

    public ?ConfirmationTokensResourceShipping $shipping;

    #[Required]
    public bool $use_stripe_sdk;
}
