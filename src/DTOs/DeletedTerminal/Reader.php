<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\DeletedTerminal;

/**
 * TerminalReaderDeletedReader
 */
final class Reader extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'deleted',
        'device_type',
        'id',
        'object',
        'serial_number',
    ];

    protected const array VALIDATION = [
        'deleted' => [
            'jsonSchema' => '{"enum":[true]}',
        ],
        'id' => [
            'maxLength' => 5000,
        ],
        'serial_number' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Always true for a deleted object
     */
    public bool $deleted {
        set {
            $this->assigning('deleted', $value);
            $this->deleted = $value;
        }
    }
    /**
     * Device type of the reader.
     */
    public \StripeSDK\Enums\DeviceTypeEnum $device_type;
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
     * String representing the object's type. Objects of the same type share the same value.
     */
    public \StripeSDK\Enums\Object\TerminalReaderEnum $object;
    /**
     * Serial number of the reader.
     */
    public string $serial_number {
        set {
            $this->assigning('serial_number', $value);
            $this->serial_number = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deleted' => is_bool($value) ? $this->deleted = $value : parent::assignMember($name, $value),
            'device_type' => is_string($value) ? $this->device_type = \StripeSDK\Enums\DeviceTypeEnum::from($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'object' => is_string($value) ? $this->object = \StripeSDK\Enums\Object\TerminalReaderEnum::from($value) : parent::assignMember($name, $value),
            'serial_number' => is_string($value) ? $this->serial_number = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
