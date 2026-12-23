<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\EndingBeforeExpandLimitRelationshipStartingAfterQuery;

use \SDKRuntime\Models\DTO;

final class Relationship extends DTO
{
    public bool $authorizer;

    public bool $director;

    public bool $executive;

    public bool $legal_guardian;

    public bool $owner;

    public bool $representative;
}
