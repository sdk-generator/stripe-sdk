<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sigma\SavedQueries\ById;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    #[Length(max: 5000)]
    public string $name;

    #[Length(max: 100000)]
    public string $sql;
}
