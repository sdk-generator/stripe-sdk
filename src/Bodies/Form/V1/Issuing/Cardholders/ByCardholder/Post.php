<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Issuing\Cardholders\ByCardholder;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'billing' => 'nested',
        'company' => 'nested',
        'expand' => 'nested',
        'individual' => 'nested',
        'metadata' => 'deepObject',
        'preferred_locales' => 'nested',
        'spending_controls' => 'nested',
    ];

    /**
     * The cardholder's billing address.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\ByCardholderBillingDTO $billing;
    /**
     * Additional information about a `company` cardholder.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\ByCardholderCompanyDTO $company;
    /**
     * The cardholder's email address.
     */
    public string $email;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * Additional information about an `individual` cardholder.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\ByCardholderIndividualDTO $individual;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\ByCardholderMetadataMap $metadata;
    /**
     * The cardholder's phone number. This is required for all cardholders who will be creating EU cards. See the [3D Secure documentation](https://docs.stripe.com/issuing/3d-secure) for more details.
     */
    public string $phone_number;
    /**
     * The cardholder’s preferred locales (languages), ordered by preference. Locales can be `de`, `en`, `es`, `fr`, or `it`.
     *  This changes the language of the [3D Secure flow](https://docs.stripe.com/issuing/3d-secure) and one-time password messages sent to the cardholder.
     */
    public \StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\PreferredLocalesCollection $preferred_locales;
    /**
     * Rules that control spending across this cardholder's cards. Refer to our [documentation](https://docs.stripe.com/issuing/controls/spending-controls) for more details.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControlsDTO $spending_controls;
    /**
     * Specifies whether to permit authorizations on this cardholder's cards.
     */
    public \StripeSDK\Enums\V1\Issuing\Cardholders\ByCardholder\Post\ByCardholderStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            'phone_number' => is_string($value) ? $this->phone_number = $value : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \StripeSDK\Enums\V1\Issuing\Cardholders\ByCardholder\Post\ByCardholderStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
