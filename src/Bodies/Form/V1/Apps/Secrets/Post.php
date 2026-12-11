<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Apps\Secrets;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'scope' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'name',
        'payload',
        'scope',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 5000,
        ],
        'payload' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The Unix timestamp for the expiry time of the secret, after which the secret deletes.
     * Format: unix-time
     */
    public int $expires_at;
    /**
     * A name for the secret that's unique within the scope.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    /**
     * The plaintext secret value to be stored.
     */
    public string $payload {
        set {
            $this->assigning('payload', $value);
            $this->payload = $value;
        }
    }
    /**
     * Specifies the scoping of the secret. Requests originating from UI extensions can only access account-scoped secrets or secrets scoped to their own user.
     */
    public \StripeSDK\DTOs\V1\Apps\Secrets\Post\SecretsScopeDTO $scope;
}
