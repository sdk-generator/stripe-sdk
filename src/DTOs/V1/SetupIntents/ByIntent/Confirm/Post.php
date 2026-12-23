<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostSetupIntentsIntentConfirmBodyAllowedPaymentMethodTypes, StringMap};
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\{PaymentMethodData, PaymentMethodOptions};

final class Post extends DTO
{
    public PostSetupIntentsIntentConfirmBodyAllowedPaymentMethodTypes $allowed_payment_method_types;

    #[Length(max: 5000)]
    public string $client_secret;

    #[Length(max: 5000)]
    public string $confirmation_token;

    public StringMap $expand;

    public string|stdClass $mandate_data;

    #[Length(max: 5000)]
    public string $payment_method;

    public PaymentMethodData $payment_method_data;

    public PaymentMethodOptions $payment_method_options;

    public string $return_url;

    public bool $use_stripe_sdk;
}
