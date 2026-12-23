<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\SetupAttemptFlowDirections;

final class SetupAttempt extends DTO
{
    public string|Application|null $application;

    public bool $attach_to_self;

    #[Required]
    public int $created;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public ?SetupAttemptFlowDirections $flow_directions;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'setup_attempt';

    public string|Account|null $on_behalf_of;

    #[Required]
    public string|PaymentMethod $payment_method;

    #[Required]
    public SetupAttemptPaymentMethodDetails $payment_method_details;

    public ?ApiErrors $setup_error;

    #[Required]
    public string|SetupIntent $setup_intent;

    #[Required, Length(max: 5000)]
    public string $status;

    #[Required, Length(max: 5000)]
    public string $usage;
}
