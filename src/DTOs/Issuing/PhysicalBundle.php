<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

/**
 * Physical Bundle
 *
 * A Physical Bundle represents the bundle of physical items - card stock, carrier letter, and envelope - that is shipped to a cardholder when you create a physical card.
 */
final class PhysicalBundle extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'features',
        'id',
        'livemode',
        'name',
        'object',
        'status',
        'type',
    ];

    protected const array VALIDATION = [
        'id' => [
            'maxLength' => 5000,
        ],
        'name' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\Issuing\PhysicalBundleFeatures $features;
    /**
     * Unique identifier for the object.
     */
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    /**
     * If the object exists in live mode, the value is `true`. If the object exists in test mode, the value is `false`.
     */
    public bool $livemode;
    /**
     * Friendly display name.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    /**
     * String representing the object's type. Objects of the same type share the same value.
     */
    public \StripeSDK\Enums\Object\PhysicalBundleEnum $object;
    /**
     * Whether this physical bundle can be used to create cards.
     */
    public \StripeSDK\Enums\Status\PhysicalBundleEnum $status;
    /**
     * Whether this physical bundle is a standard Stripe offering or custom-made for you.
     */
    public \StripeSDK\Enums\Type\PhysicalBundleEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'features' => $value instanceof \stdClass ? $this->features = new \StripeSDK\DTOs\Issuing\PhysicalBundleFeatures($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'livemode' => is_bool($value) ? $this->livemode = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'object' => is_string($value) ? $this->object = \StripeSDK\Enums\Object\PhysicalBundleEnum::from($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \StripeSDK\Enums\Status\PhysicalBundleEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\PhysicalBundleEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
