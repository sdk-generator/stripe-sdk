<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class FileLink extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public bool $expired;

    public ?int $expires_at;

    #[Required]
    public string|File $file;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'file_link';

    #[Length(max: 5000), NullableField]
    public ?string $url;
}
