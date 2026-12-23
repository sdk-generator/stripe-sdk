<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentIntentNextActionDisplayBankTransferInstructionsFinancialAddresses;
use \StripeSDK\Enums\PaymentIntentNextActionDisplayBankTransferInstructionsType;

final class PaymentIntentNextActionDisplayBankTransferInstructions extends DTO
{
    public ?int $amount_remaining;

    public ?string $currency;

    public PaymentIntentNextActionDisplayBankTransferInstructionsFinancialAddresses $financial_addresses;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_instructions_url;

    #[Length(max: 5000), NullableField]
    public ?string $reference;

    #[Required]
    public PaymentIntentNextActionDisplayBankTransferInstructionsType $type;
}
