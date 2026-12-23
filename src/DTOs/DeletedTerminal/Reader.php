<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\DeletedTerminal;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\DeletedTerminal\ReaderDeviceType;

final class Reader extends DTO
{
    #[Wire('deleted')]
    public const bool DELETED = true;

    #[Required]
    public ReaderDeviceType $device_type;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'terminal.reader';

    #[Required, Length(max: 5000)]
    public string $serial_number;
}
