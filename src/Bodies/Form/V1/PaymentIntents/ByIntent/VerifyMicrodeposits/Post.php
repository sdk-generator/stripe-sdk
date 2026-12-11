<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentIntents\ByIntent\VerifyMicrodeposits;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'amounts' => 'nested',
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'client_secret' => [
            'maxLength' => 5000,
        ],
        'descriptor_code' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Two positive integers, in *cents*, equal to the values of the microdeposits sent to the bank account.
     */
    public \TypedArray\IntegerArray $amounts;
    /**
     * The client secret of the PaymentIntent.
     */
    public string $client_secret {
        set {
            $this->assigning('client_secret', $value);
            $this->client_secret = $value;
        }
    }
    /**
     * A six-character code starting with SM present in the microdeposit sent to the bank account.
     */
    public string $descriptor_code {
        set {
            $this->assigning('descriptor_code', $value);
            $this->descriptor_code = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
