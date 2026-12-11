<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Products\ById;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'description' => 'nested',
        'expand' => 'nested',
        'images' => 'nested',
        'marketing_features' => 'nested',
        'metadata' => 'nested',
        'package_dimensions' => 'nested',
        'tax_code' => 'nested',
        'tax_details' => 'nested',
        'unit_label' => 'nested',
        'url' => 'nested',
    ];

    protected const array VALIDATION = [
        'default_price' => [
            'maxLength' => 5000,
        ],
        'description' => [
            'maxLength' => 40000,
        ],
        'name' => [
            'maxLength' => 5000,
        ],
        'statement_descriptor' => [
            'maxLength' => 22,
        ],
        'unit_label' => [
            'maxLength' => 12,
        ],
    ];

    /**
     * Whether the product is available for purchase.
     */
    public bool $active;
    /**
     * The ID of the [Price](https://docs.stripe.com/api/prices) object that is the default price for this product.
     */
    public string $default_price {
        set {
            $this->assigning('default_price', $value);
            $this->default_price = $value;
        }
    }
    /**
     * The product's description, meant to be displayable to the customer. Use this field to optionally store a long form explanation of the product being sold for your own rendering purposes.
     */
    public string|\SDKGenerator\Runtime\Clear $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A list of up to 8 URLs of images for this product, meant to be displayable to the customer.
     */
    public \TypedArray\StringArray|\SDKGenerator\Runtime\Clear $images;
    /**
     * A list of up to 15 marketing features for this product. These are displayed in [pricing tables](https://docs.stripe.com/payments/checkout/pricing-table).
     */
    public \StripeSDK\Collections\V1\Products\ById\Post\MarketingFeaturesArray|\SDKGenerator\Runtime\Clear $marketing_features;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Products\ById\Post\ByIdMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * The product's name, meant to be displayable to the customer.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    /**
     * The dimensions of this product for shipping purposes.
     */
    public \StripeSDK\DTOs\V1\Products\ById\Post\PackageDimensionsDTO|\SDKGenerator\Runtime\Clear $package_dimensions;
    /**
     * Whether this product is shipped (i.e., physical goods).
     */
    public bool $shippable;
    /**
     * An arbitrary string to be displayed on your customer's credit card or bank statement. While most banks display this information consistently, some may display it incorrectly or not at all.
     *
     * This may be up to 22 characters. The statement description may not include `<`, `>`, `\`, `"`, `'` characters, and will appear on your customer's statement in capital letters. Non-ASCII characters are automatically stripped.
     *  It must contain at least one letter. May only be set if `type=service`. Only used for subscription payments.
     */
    public string $statement_descriptor {
        set {
            $this->assigning('statement_descriptor', $value);
            $this->statement_descriptor = $value;
        }
    }
    /**
     * A [tax code](https://docs.stripe.com/tax/tax-categories) ID.
     */
    public string|\SDKGenerator\Runtime\Clear $tax_code;
    /**
     * Tax details for this product, including the [tax code](/tax/tax-codes) and an optional performance location.
     */
    public \StripeSDK\DTOs\V1\Products\ById\Post\TaxDetailsDTO|\SDKGenerator\Runtime\Clear $tax_details;
    /**
     * A label that represents units of this product. When set, this will be included in customers' receipts, invoices, Checkout, and the customer portal. May only be set if `type=service`.
     */
    public string|\SDKGenerator\Runtime\Clear $unit_label {
        set {
            $this->assigning('unit_label', $value);
            $this->unit_label = $value;
        }
    }
    /**
     * A URL of a publicly-accessible webpage for this product.
     */
    public string|\SDKGenerator\Runtime\Clear $url;
}
