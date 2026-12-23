<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentIntentsIntentConfirmBodyAllowedPaymentMethodTypes,
    PostPaymentIntentsIntentConfirmBodyExcludedPaymentMethodTypes, StringMap
};
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\{
    Hooks, PaymentMethodData, PaymentMethodOptions, RadarOptions
};
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\AmountDetails\Option1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentDetails\Option1 as Option12;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\Shipping\Option1 as Option13;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\{PostCaptureMethod, PostSetupFutureUsage};

final class Post extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyAllowedPaymentMethodTypes $allowed_payment_method_types;

    public string|Option1 $amount_details;

    public int $amount_to_confirm;

    public PostCaptureMethod $capture_method;

    #[Length(max: 5000)]
    public string $client_secret;

    #[Length(max: 5000)]
    public string $confirmation_token;

    public bool $error_on_requires_action;

    public PostPaymentIntentsIntentConfirmBodyExcludedPaymentMethodTypes|string $excluded_payment_method_types;

    public StringMap $expand;

    public Hooks $hooks;

    #[Length(max: 5000)]
    public string $mandate;

    public string|stdClass $mandate_data;

    public bool|string $off_session;

    public string|Option12 $payment_details;

    #[Length(max: 5000)]
    public string $payment_method;

    public PaymentMethodData $payment_method_data;

    public PaymentMethodOptions $payment_method_options;

    public RadarOptions $radar_options;

    public string $receipt_email;

    public string $return_url;

    public PostSetupFutureUsage $setup_future_usage;

    public string|Option13 $shipping;

    public bool $use_stripe_sdk;
}
