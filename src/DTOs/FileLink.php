<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * File Link
 *
 * To share the contents of a `File` object with non-Stripe users, you can
 * create a `FileLink`. `FileLink`s contain a URL that you can use to
 * retrieve the contents of the file without authentication.
 */
final class FileLink extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'created',
        'expired',
        'file',
        'id',
        'livemode',
        'metadata',
        'object',
    ];

    protected const array VALIDATION = [
        'id' => [
            'maxLength' => 5000,
        ],
        'url' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Time at which the object was created. Measured in seconds since the Unix epoch.
     * Format: unix-time
     */
    public int $created;
    /**
     * Returns if the link is already expired.
     */
    public bool $expired;
    /**
     * Time that the link expires.
     * Format: unix-time
     */
    public ?int $expires_at;
    /**
     * The file object this link points to.
     */
    public \StripeSDK\DTOs\FileLink\FileDTO $file;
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
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format.
     */
    public \StripeSDK\DTOs\FileLink\MetadataMap $metadata;
    /**
     * String representing the object's type. Objects of the same type share the same value.
     */
    public \StripeSDK\Enums\Object\FileLinkEnum $object;
    /**
     * The publicly accessible URL to download the file.
     */
    public ?string $url {
        set {
            $this->assigning('url', $value);
            $this->url = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'created' => is_int($value) ? $this->created = $value : parent::assignMember($name, $value),
            'expired' => is_bool($value) ? $this->expired = $value : parent::assignMember($name, $value),
            'expires_at' => $value === null || is_int($value) ? $this->expires_at = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'livemode' => is_bool($value) ? $this->livemode = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\FileLink\MetadataMap($value) : parent::assignMember($name, $value),
            'object' => is_string($value) ? $this->object = \StripeSDK\Enums\Object\FileLinkEnum::from($value) : parent::assignMember($name, $value),
            'url' => $value === null || is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
