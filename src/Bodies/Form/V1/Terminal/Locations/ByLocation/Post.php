<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Terminal\Locations\ByLocation;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'address' => 'nested',
        'address_kana' => 'nested',
        'address_kanji' => 'nested',
        'configuration_overrides' => 'nested',
        'display_name' => 'nested',
        'display_name_kana' => 'nested',
        'display_name_kanji' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
        'phone' => 'nested',
    ];

    protected const array VALIDATION = [
        'configuration_overrides' => [
            'maxLength' => 1000,
        ],
        'display_name' => [
            'maxLength' => 1000,
        ],
        'display_name_kana' => [
            'maxLength' => 1000,
        ],
        'display_name_kanji' => [
            'maxLength' => 1000,
        ],
    ];

    /**
     * The full address of the location. You can't change the location's `country`. If you need to modify the `country` field, create a new `Location` object and re-register any existing readers to that location.
     */
    public \StripeSDK\DTOs\V1\Terminal\Locations\ByLocation\Post\ByLocationAddressDTO $address;
    /**
     * The Kana variation of the full address of the location (Japan only).
     */
    public \StripeSDK\DTOs\V1\Terminal\Locations\ByLocation\Post\AddressKanaDTO $address_kana;
    /**
     * The Kanji variation of the full address of the location (Japan only).
     */
    public \StripeSDK\DTOs\V1\Terminal\Locations\ByLocation\Post\AddressKanjiDTO $address_kanji;
    /**
     * The ID of a configuration that will be used to customize all readers in this location.
     */
    public string|\SDKGenerator\Runtime\Clear $configuration_overrides {
        set {
            $this->assigning('configuration_overrides', $value);
            $this->configuration_overrides = $value;
        }
    }
    /**
     * A name for the location.
     */
    public string|\SDKGenerator\Runtime\Clear $display_name {
        set {
            $this->assigning('display_name', $value);
            $this->display_name = $value;
        }
    }
    /**
     * The Kana variation of the name for the location (Japan only).
     */
    public string|\SDKGenerator\Runtime\Clear $display_name_kana {
        set {
            $this->assigning('display_name_kana', $value);
            $this->display_name_kana = $value;
        }
    }
    /**
     * The Kanji variation of the name for the location (Japan only).
     */
    public string|\SDKGenerator\Runtime\Clear $display_name_kanji {
        set {
            $this->assigning('display_name_kanji', $value);
            $this->display_name_kanji = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Terminal\Locations\ByLocation\Post\ByLocationMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * The phone number for the location.
     */
    public string|\SDKGenerator\Runtime\Clear $phone;
}
