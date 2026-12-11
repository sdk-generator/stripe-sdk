<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Sigma\SavedQueries\ById;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 5000,
        ],
        'sql' => [
            'maxLength' => 100000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The name of the query to update.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    /**
     * The sql statement to update the specified query statement with. This should be a valid ANSI SQL statement that can be run in Sigma.
     */
    public string $sql {
        set {
            $this->assigning('sql', $value);
            $this->sql = $value;
        }
    }
}
