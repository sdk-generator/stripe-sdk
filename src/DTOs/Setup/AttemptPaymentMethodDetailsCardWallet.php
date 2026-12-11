<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Setup;

/**
 * setup_attempt_payment_method_details_card_wallet
 */
final class AttemptPaymentMethodDetailsCardWallet extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \stdClass $apple_pay;
    public \stdClass $google_pay;
    /**
     * The type of the card wallet, one of `apple_pay`, `google_pay`, or `link`. An additional hash is included on the Wallet subhash with a name matching this value. It contains additional information specific to the card wallet type.
     */
    public \StripeSDK\Enums\Type\DetailsCardWalletEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\DetailsCardWalletEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
