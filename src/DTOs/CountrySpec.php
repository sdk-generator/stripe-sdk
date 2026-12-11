<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * Country Spec
 *
 * Stripe needs to collect certain pieces of information about each account
 * created. These requirements can differ depending on the account's country. The
 * Country Specs API makes these rules available to your integration.
 *
 * You can also view the information from this API call as [an online
 * guide](/docs/connect/required-verification-information).
 */
final class CountrySpec extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'default_currency',
        'id',
        'object',
        'supported_bank_account_currencies',
        'supported_payment_currencies',
        'supported_payment_methods',
        'supported_transfer_countries',
        'verification_fields',
    ];

    protected const array VALIDATION = [
        'default_currency' => [
            'maxLength' => 5000,
        ],
        'id' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The default currency for this country. This applies to both payment methods and bank accounts.
     */
    public string $default_currency {
        set {
            $this->assigning('default_currency', $value);
            $this->default_currency = $value;
        }
    }
    /**
     * Unique identifier for the object. Represented as the ISO country code for this country.
     */
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    /**
     * String representing the object's type. Objects of the same type share the same value.
     */
    public \StripeSDK\Enums\Object\CountrySpecEnum $object;
    /**
     * Currencies that can be accepted in the specific country (for transfers).
     */
    public \StripeSDK\DTOs\CountrySpec\AccountCurrenciesMap $supported_bank_account_currencies;
    /**
     * Currencies that can be accepted in the specified country (for payments).
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $supported_payment_currencies;
    /**
     * Payment methods available in the specified country. You may need to enable some payment methods (e.g., [ACH](https://stripe.com/docs/ach)) on your account before they appear in this list. The `stripe` payment method refers to [charging through your platform](https://stripe.com/docs/connect/destination-charges).
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $supported_payment_methods;
    /**
     * Countries that can accept transfers from the specified country.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $supported_transfer_countries;
    public \StripeSDK\DTOs\CountrySpec\VerificationFields $verification_fields;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'default_currency' => is_string($value) ? $this->default_currency = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'object' => is_string($value) ? $this->object = \StripeSDK\Enums\Object\CountrySpecEnum::from($value) : parent::assignMember($name, $value),
            'supported_bank_account_currencies' => $value instanceof \stdClass ? $this->supported_bank_account_currencies = new \StripeSDK\DTOs\CountrySpec\AccountCurrenciesMap($value) : parent::assignMember($name, $value),
            'supported_payment_currencies' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->supported_payment_currencies = $list : parent::assignMember($name, $value),
            'supported_payment_methods' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->supported_payment_methods = $list : parent::assignMember($name, $value),
            'supported_transfer_countries' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->supported_transfer_countries = $list : parent::assignMember($name, $value),
            'verification_fields' => $value instanceof \stdClass ? $this->verification_fields = new \StripeSDK\DTOs\CountrySpec\VerificationFields($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
