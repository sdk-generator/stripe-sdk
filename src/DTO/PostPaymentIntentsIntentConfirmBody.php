<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentIntentsIntentConfirmBodyAllowedPaymentMethodTypes,
    PostPaymentIntentsIntentConfirmBodyExcludedPaymentMethodTypes, StringMap
};
use \StripeSDK\Enums\{CaptureMethod2, SetupFutureUsage5};

final class PostPaymentIntentsIntentConfirmBody extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyAllowedPaymentMethodTypes $allowed_payment_method_types;

    public string|PostPaymentIntentsIntentConfirmBodyAmountDetailsOption1 $amount_details;

    public int $amount_to_confirm;

    public CaptureMethod2 $capture_method;

    #[Length(max: 5000)]
    public string $client_secret;

    #[Length(max: 5000)]
    public string $confirmation_token;

    public bool $error_on_requires_action;

    public PostPaymentIntentsIntentConfirmBodyExcludedPaymentMethodTypes|string $excluded_payment_method_types;

    public StringMap $expand;

    public PostPaymentIntentsIntentConfirmBodyHooks $hooks;

    #[Length(max: 5000)]
    public string $mandate;

    public string|stdClass $mandate_data;

    public bool|string $off_session;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentDetailsOption1 $payment_details;

    #[Length(max: 5000)]
    public string $payment_method;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodData $payment_method_data;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptions $payment_method_options;

    public PostPaymentIntentsIntentConfirmBodyRadarOptions $radar_options;

    public string $receipt_email;

    public string $return_url;

    public SetupFutureUsage5 $setup_future_usage;

    public string|PostPaymentIntentsIntentConfirmBodyShippingOption1 $shipping;

    public bool $use_stripe_sdk;
}
