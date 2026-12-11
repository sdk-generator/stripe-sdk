<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Apps\Secrets\Delete;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'scope' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'name',
        'scope',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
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
     * Specifies the scoping of the secret. Requests originating from UI extensions can only access account-scoped secrets or secrets scoped to their own user.
     */
    public \StripeSDK\DTOs\V1\Apps\Secrets\Delete\Post\SecretsScopeDTO $scope;
}
