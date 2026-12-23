<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsInteracPresentReceiptAccountType;

final class PaymentMethodDetailsInteracPresentReceipt extends DTO
{
    public PaymentMethodDetailsInteracPresentReceiptAccountType $account_type;

    #[Length(max: 5000), NullableField]
    public ?string $application_cryptogram;

    #[Length(max: 5000), NullableField]
    public ?string $application_preferred_name;

    #[Length(max: 5000), NullableField]
    public ?string $authorization_code;

    #[Length(max: 5000), NullableField]
    public ?string $authorization_response_code;

    #[Length(max: 5000), NullableField]
    public ?string $cardholder_verification_method;

    #[Length(max: 5000), NullableField]
    public ?string $dedicated_file_name;

    #[Length(max: 5000), NullableField]
    public ?string $terminal_verification_results;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_status_information;
}
