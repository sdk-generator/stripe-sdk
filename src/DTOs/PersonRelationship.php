<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PersonRelationship extends DTO
{
    public ?bool $authorizer;

    public ?bool $director;

    public ?bool $executive;

    public ?bool $legal_guardian;

    public ?bool $owner;

    public ?float $percent_ownership;

    public ?bool $representative;

    #[Length(max: 5000), NullableField]
    public ?string $title;
}
