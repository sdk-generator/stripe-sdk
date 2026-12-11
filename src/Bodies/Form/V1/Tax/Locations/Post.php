<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Tax\Locations;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'address' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'address',
        'type',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The physical address of the tax location.
     */
    public \StripeSDK\DTOs\V1\Tax\Locations\Post\LocationsAddressDTO $address;
    /**
     * Details to identify the tax location by its venue, types of events held, or available services, such as "A spacious auditorium suitable for large concerts and events.".
     */
    public string $description {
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
     * The type of tax location. The only supported value is "performance".
     */
    public \StripeSDK\Enums\Type\TaxLocationEnum $type;
}
