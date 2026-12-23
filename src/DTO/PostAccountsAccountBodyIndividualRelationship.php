<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodyIndividualRelationship extends DTO
{
    public bool $director;

    public bool $executive;

    public bool $owner;

    public float|string $percent_ownership;

    #[Length(max: 5000)]
    public string $title;
}
