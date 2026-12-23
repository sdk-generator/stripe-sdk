<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSetupIntentsIntentBodyAllowedPaymentMethodTypes, PostSetupIntentsIntentBodyExcludedPaymentMethodTypes,
    PostSetupIntentsIntentBodyFlowDirections, StringMap
};
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\{PaymentMethodData, PaymentMethodOptions};

final class Post extends DTO
{
    public PostSetupIntentsIntentBodyAllowedPaymentMethodTypes|string $allowed_payment_method_types;

    public bool $attach_to_self;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 1000)]
    public string $description;

    public PostSetupIntentsIntentBodyExcludedPaymentMethodTypes|string $excluded_payment_method_types;

    public StringMap $expand;

    public PostSetupIntentsIntentBodyFlowDirections $flow_directions;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 100)]
    public string $payment_method_configuration;

    public PaymentMethodData $payment_method_data;

    public PaymentMethodOptions $payment_method_options;
}
