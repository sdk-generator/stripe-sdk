<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ApiErrorsType;

final class ApiErrors extends DTO
{
    #[Length(max: 5000)]
    public string $advice_code;

    #[Length(max: 5000)]
    public string $charge;

    #[Length(max: 5000)]
    public string $code;

    #[Length(max: 5000)]
    public string $decline_code;

    #[Length(max: 5000)]
    public string $doc_url;

    #[Length(max: 40000)]
    public string $message;

    #[Length(max: 5000)]
    public string $network_advice_code;

    #[Length(max: 5000)]
    public string $network_decline_code;

    #[Length(max: 5000)]
    public string $param;

    public PaymentIntent $payment_intent;

    public PaymentMethod $payment_method;

    #[Length(max: 5000)]
    public string $payment_method_type;

    #[Length(max: 5000)]
    public string $request_log_url;

    public SetupIntent $setup_intent;

    #[Discriminator('object')]
    public BankAccount|Card|Source $source;

    #[Required]
    public ApiErrorsType $type;
}
