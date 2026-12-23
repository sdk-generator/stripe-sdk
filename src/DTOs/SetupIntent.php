<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    SetupIntentAllowedPaymentMethodTypes, SetupIntentExcludedPaymentMethodTypes, SetupIntentFlowDirections, StringMap,
    Strings
};
use \StripeSDK\Enums\{SetupIntentCancellationReason, SetupIntentStatus};

final class SetupIntent extends DTO
{
    public ?SetupIntentAllowedPaymentMethodTypes $allowed_payment_method_types;

    public string|Application|null $application;

    public bool $attach_to_self;

    public ?PaymentFlowsAutomaticPaymentMethodsSetupIntent $automatic_payment_methods;

    public ?SetupIntentCancellationReason $cancellation_reason;

    #[Length(max: 5000), NullableField]
    public ?string $client_secret;

    #[Required]
    public int $created;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?SetupIntentExcludedPaymentMethodTypes $excluded_payment_method_types;

    public ?SetupIntentFlowDirections $flow_directions;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?ApiErrors $last_setup_error;

    public string|SetupAttempt|null $latest_attempt;

    #[Required]
    public bool $livemode;

    public ?SmorResourceManagedPayments $managed_payments;

    public string|Mandate|null $mandate;

    public ?StringMap $metadata;

    public ?SetupIntentNextAction $next_action;

    #[Wire('object')]
    public const string OBJECT = 'setup_intent';

    public string|Account|null $on_behalf_of;

    public string|PaymentMethod|null $payment_method;

    public ?PaymentMethodConfigBizPaymentMethodConfigurationDetails $payment_method_configuration_details;

    public ?SetupIntentPaymentMethodOptions $payment_method_options;

    #[Required]
    public Strings $payment_method_types;

    public string|Mandate|null $single_use_mandate;

    #[Required]
    public SetupIntentStatus $status;

    #[Required, Length(max: 5000)]
    public string $usage;
}
