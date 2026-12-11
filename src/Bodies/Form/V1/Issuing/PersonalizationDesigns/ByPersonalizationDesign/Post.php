<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'card_logo' => 'nested',
        'carrier_text' => 'nested',
        'expand' => 'nested',
        'lookup_key' => 'nested',
        'metadata' => 'deepObject',
        'name' => 'nested',
        'preferences' => 'nested',
    ];

    protected const array VALIDATION = [
        'lookup_key' => [
            'maxLength' => 200,
        ],
        'name' => [
            'maxLength' => 200,
        ],
        'physical_bundle' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The file for the card logo, for use with physical bundles that support card logos. Must have a `purpose` value of `issuing_logo`.
     */
    public string|\SDKGenerator\Runtime\Clear $card_logo;
    /**
     * Hash containing carrier text, for use with physical bundles that support carrier text.
     */
    public \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post\CarrierTextDTO|\SDKGenerator\Runtime\Clear $carrier_text;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A lookup key used to retrieve personalization designs dynamically from a static string. This may be up to 200 characters.
     */
    public string|\SDKGenerator\Runtime\Clear $lookup_key {
        set {
            $this->assigning('lookup_key', $value);
            $this->lookup_key = $value;
        }
    }
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post\ByPersonalizationDesignMetadataMap $metadata;
    /**
     * Friendly display name. Providing an empty string will set the field to null.
     */
    public string|\SDKGenerator\Runtime\Clear $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    /**
     * The physical bundle object belonging to this personalization design.
     */
    public string $physical_bundle {
        set {
            $this->assigning('physical_bundle', $value);
            $this->physical_bundle = $value;
        }
    }
    /**
     * Information on whether this personalization design is used to create cards when one is not specified.
     */
    public \StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Post\ByPersonalizationDesignPreferencesDTO $preferences;
    /**
     * If set to true, will atomically remove the lookup key from the existing personalization design, and assign it to this personalization design.
     */
    public bool $transfer_lookup_key;
}
