<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Terminal;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\TerminalReaderReaderResourceReaderAction;
use \StripeSDK\Enums\ReaderStatus;
use \StripeSDK\Enums\DeletedTerminal\ReaderDeviceType;

final class Reader extends DTO
{
    public ?TerminalReaderReaderResourceReaderAction $action;

    #[Length(max: 5000), NullableField]
    public ?string $device_sw_version;

    #[Required]
    public ReaderDeviceType $device_type;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000), NullableField]
    public ?string $ip_address;

    #[Required, Length(max: 5000)]
    public string $label;

    public ?int $last_seen_at;

    #[Required]
    public bool $livemode;

    public string|Location|null $location;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'terminal.reader';

    #[Required, Length(max: 5000)]
    public string $serial_number;

    public ?ReaderStatus $status;
}
