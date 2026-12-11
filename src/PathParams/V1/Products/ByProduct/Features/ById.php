<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Products\ByProduct\Features;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'product',
    ];

    protected const array VALIDATION = [
        'id' => [
            'maxLength' => 5000,
        ],
        'product' => [
            'maxLength' => 5000,
        ],
    ];

    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public string $product {
        set {
            $this->assigning('product', $value);
            $this->product = $value;
        }
    }

    public function __construct(string $id, string $product)
    {
        $this->id = $id;
        $this->product = $product;
        $this->validateLevel('request');
    }
}
