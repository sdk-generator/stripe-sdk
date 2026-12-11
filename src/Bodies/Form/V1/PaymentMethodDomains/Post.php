<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentMethodDomains;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'domain_name',
    ];

    protected const array VALIDATION = [
        'domain_name' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The domain name that this payment method domain object represents.
     */
    public string $domain_name {
        set {
            $this->assigning('domain_name', $value);
            $this->domain_name = $value;
        }
    }
    /**
     * Whether this payment method domain is enabled. If the domain is not enabled, payment methods that require a payment method domain will not appear in Elements or Embedded Checkout.
     */
    public bool $enabled;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
