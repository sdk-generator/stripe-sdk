<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\File\Links;
use \StripeSDK\Enums\FilePurpose;

final class File extends DTO
{
    #[Required]
    public int $created;

    public ?int $expires_at;

    #[Length(max: 5000), NullableField]
    public ?string $filename;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?Links $links;

    #[Wire('object')]
    public const string OBJECT = 'file';

    #[Required]
    public FilePurpose $purpose;

    #[Required]
    public int $size;

    #[Length(max: 5000), NullableField]
    public ?string $title;

    #[Length(max: 5000), NullableField]
    public ?string $type;

    #[Length(max: 5000), NullableField]
    public ?string $url;
}
