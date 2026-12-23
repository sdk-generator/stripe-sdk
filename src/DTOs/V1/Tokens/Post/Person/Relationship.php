<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Relationship extends DTO
{
    public bool $authorizer;

    public bool $director;

    public bool $executive;

    public bool $legal_guardian;

    public bool $owner;

    public float|string $percent_ownership;

    public bool $representative;

    #[Length(max: 5000)]
    public string $title;
}
