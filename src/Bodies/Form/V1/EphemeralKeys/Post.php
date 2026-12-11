<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\EphemeralKeys;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'issuing_card' => [
            'maxLength' => 5000,
        ],
        'nonce' => [
            'maxLength' => 5000,
        ],
        'verification_session' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The ID of the Customer you'd like to modify using the resulting ephemeral key.
     */
    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The ID of the Issuing Card you'd like to access using the resulting ephemeral key.
     */
    public string $issuing_card {
        set {
            $this->assigning('issuing_card', $value);
            $this->issuing_card = $value;
        }
    }
    /**
     * A single-use token, created by Stripe.js, used for creating ephemeral keys for Issuing Cards without exchanging sensitive information.
     */
    public string $nonce {
        set {
            $this->assigning('nonce', $value);
            $this->nonce = $value;
        }
    }
    /**
     * The ID of the Identity VerificationSession you'd like to access using the resulting ephemeral key
     */
    public string $verification_session {
        set {
            $this->assigning('verification_session', $value);
            $this->verification_session = $value;
        }
    }
}
