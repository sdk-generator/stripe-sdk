<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PaymentIntentAllowedPaymentMethodTypes, PaymentIntentExcludedPaymentMethodTypes, StringMap, Strings
};
use \StripeSDK\Enums\{
    PaymentIntentCancellationReason, PaymentIntentCaptureMethod, PaymentIntentConfirmationMethod,
    PaymentIntentSetupFutureUsage, PaymentIntentStatus
};

final class PaymentIntent extends DTO
{
    public ?PaymentIntentAllowedPaymentMethodTypes $allowed_payment_method_types;

    public int $amount;

    public int $amount_capturable;

    public stdClass $amount_details;

    public int $amount_received;

    public string|Application|null $application;

    public ?int $application_fee_amount;

    public ?PaymentFlowsAutomaticPaymentMethodsPaymentIntent $automatic_payment_methods;

    public ?int $canceled_at;

    public ?PaymentIntentCancellationReason $cancellation_reason;

    public PaymentIntentCaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $client_secret;

    public PaymentIntentConfirmationMethod $confirmation_method;

    #[Required]
    public int $created;

    public string $currency;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?PaymentIntentExcludedPaymentMethodTypes $excluded_payment_method_types;

    public PaymentFlowsPaymentIntentAsyncWorkflows $hooks;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?ApiErrors $last_payment_error;

    public string|Charge|null $latest_charge;

    #[Required]
    public bool $livemode;

    public ?SmorResourceManagedPayments $managed_payments;

    public StringMap $metadata;

    public ?PaymentIntentNextAction $next_action;

    #[Wire('object')]
    public const string OBJECT = 'payment_intent';

    public string|Account|null $on_behalf_of;

    public PaymentFlowsPaymentDetails $payment_details;

    public string|PaymentMethod|null $payment_method;

    public ?PaymentMethodConfigBizPaymentMethodConfigurationDetails $payment_method_configuration_details;

    public ?PaymentIntentPaymentMethodOptions $payment_method_options;

    public Strings $payment_method_types;

    public string|PaymentRecord|null $payment_record;

    public PaymentFlowsPaymentIntentPresentmentDetails $presentment_details;

    public ?PaymentIntentProcessing $processing;

    #[Length(max: 5000), NullableField]
    public ?string $receipt_email;

    public string|Review|null $review;

    public ?PaymentIntentSetupFutureUsage $setup_future_usage;

    public ?Shipping $shipping;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor_suffix;

    #[Required]
    public PaymentIntentStatus $status;

    public ?TransferData $transfer_data;

    #[Length(max: 5000), NullableField]
    public ?string $transfer_group;
}
