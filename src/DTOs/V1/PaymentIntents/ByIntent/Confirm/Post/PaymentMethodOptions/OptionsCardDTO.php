<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * payment_intent_param
 */
final class OptionsCardDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'cvc_token' => [
            'maxLength' => 5000,
        ],
        'network' => [
            'maxLength' => 5000,
        ],
        'statement_descriptor_suffix_kana' => [
            'maxLength' => 22,
        ],
        'statement_descriptor_suffix_kanji' => [
            'maxLength' => 17,
        ],
    ];

    public \StripeSDK\Enums\CaptureMethod\OptionsPaypalEnum $capture_method;
    public string $cvc_token {
        set {
            $this->assigning('cvc_token', $value);
            $this->cvc_token = $value;
        }
    }
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\CardInstallmentsDTO $installments;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\MandateOptionsDTO $mandate_options;
    public \StripeSDK\Enums\Network\OptionsCardEnum $network {
        set {
            $this->assigning('network', $value);
            $this->network = $value;
        }
    }
    public \StripeSDK\Enums\RequestExtendedAuthorizationEnum $request_extended_authorization;
    public \StripeSDK\Enums\RequestExtendedAuthorizationEnum $request_incremental_authorization;
    public \StripeSDK\Enums\RequestExtendedAuthorizationEnum $request_multicapture;
    public \StripeSDK\Enums\RequestExtendedAuthorizationEnum $request_overcapture;
    public \StripeSDK\Enums\RequestThreeDSecureEnum $request_three_d_secure;
    public bool $require_cvc_recollection;
    public \StripeSDK\Enums\SetupFutureUsage\OptionsUpiEnum $setup_future_usage;
    public string|\SDKGenerator\Runtime\Clear $statement_descriptor_suffix_kana {
        set {
            $this->assigning('statement_descriptor_suffix_kana', $value);
            $this->statement_descriptor_suffix_kana = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $statement_descriptor_suffix_kanji {
        set {
            $this->assigning('statement_descriptor_suffix_kanji', $value);
            $this->statement_descriptor_suffix_kanji = $value;
        }
    }
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\DSecureDTO $three_d_secure;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'capture_method' => is_string($value) ? $this->capture_method = \StripeSDK\Enums\CaptureMethod\OptionsPaypalEnum::from($value) : parent::assignMember($name, $value),
            'cvc_token' => is_string($value) ? $this->cvc_token = $value : parent::assignMember($name, $value),
            'network' => is_string($value) ? $this->network = \StripeSDK\Enums\Network\OptionsCardEnum::from($value) : parent::assignMember($name, $value),
            'request_extended_authorization' => is_string($value) ? $this->request_extended_authorization = \StripeSDK\Enums\RequestExtendedAuthorizationEnum::from($value) : parent::assignMember($name, $value),
            'request_incremental_authorization' => is_string($value) ? $this->request_incremental_authorization = \StripeSDK\Enums\RequestExtendedAuthorizationEnum::from($value) : parent::assignMember($name, $value),
            'request_multicapture' => is_string($value) ? $this->request_multicapture = \StripeSDK\Enums\RequestExtendedAuthorizationEnum::from($value) : parent::assignMember($name, $value),
            'request_overcapture' => is_string($value) ? $this->request_overcapture = \StripeSDK\Enums\RequestExtendedAuthorizationEnum::from($value) : parent::assignMember($name, $value),
            'request_three_d_secure' => is_string($value) ? $this->request_three_d_secure = \StripeSDK\Enums\RequestThreeDSecureEnum::from($value) : parent::assignMember($name, $value),
            'require_cvc_recollection' => is_bool($value) ? $this->require_cvc_recollection = $value : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\OptionsUpiEnum::from($value) : parent::assignMember($name, $value),
            'statement_descriptor_suffix_kana' => $value === '' ? $this->statement_descriptor_suffix_kana = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->statement_descriptor_suffix_kana = $value : parent::assignMember($name, $value)),
            'statement_descriptor_suffix_kanji' => $value === '' ? $this->statement_descriptor_suffix_kanji = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->statement_descriptor_suffix_kanji = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
