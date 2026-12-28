<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Account\Individual;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Relationship extends DTO
{
    public bool $director;

    public bool $executive;

    public bool $owner;

    public float|string $percent_ownership;

    #[Length(max: 5000)]
    public string $title;
}
