<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

/**
 * payment_method_options_param
 */
final class DSecureDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cryptogram',
        'transaction_id',
        'version',
    ];

    protected const array VALIDATION = [
        'cryptogram' => [
            'maxLength' => 5000,
        ],
        'requestor_challenge_indicator' => [
            'maxLength' => 2,
        ],
        'transaction_id' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\Enums\AresTransStatus\DSecureEnum $ares_trans_status;
    public string $cryptogram {
        set {
            $this->assigning('cryptogram', $value);
            $this->cryptogram = $value;
        }
    }
    public \StripeSDK\Enums\ElectronicCommerceIndicator\SecureDetailsEnum $electronic_commerce_indicator;
    public \StripeSDK\Enums\ExemptionIndicatorEnum $exemption_indicator;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\ThreeDSecure\NetworkOptionsDTO $network_options;
    public string $requestor_challenge_indicator {
        set {
            $this->assigning('requestor_challenge_indicator', $value);
            $this->requestor_challenge_indicator = $value;
        }
    }
    public string $transaction_id {
        set {
            $this->assigning('transaction_id', $value);
            $this->transaction_id = $value;
        }
    }
    public \StripeSDK\Enums\VersionEnum $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ares_trans_status' => is_string($value) ? $this->ares_trans_status = \StripeSDK\Enums\AresTransStatus\DSecureEnum::from($value) : parent::assignMember($name, $value),
            'cryptogram' => is_string($value) ? $this->cryptogram = $value : parent::assignMember($name, $value),
            'electronic_commerce_indicator' => is_string($value) ? $this->electronic_commerce_indicator = \StripeSDK\Enums\ElectronicCommerceIndicator\SecureDetailsEnum::from($value) : parent::assignMember($name, $value),
            'exemption_indicator' => is_string($value) ? $this->exemption_indicator = \StripeSDK\Enums\ExemptionIndicatorEnum::from($value) : parent::assignMember($name, $value),
            'requestor_challenge_indicator' => is_string($value) ? $this->requestor_challenge_indicator = $value : parent::assignMember($name, $value),
            'transaction_id' => is_string($value) ? $this->transaction_id = $value : parent::assignMember($name, $value),
            'version' => is_string($value) ? $this->version = \StripeSDK\Enums\VersionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
