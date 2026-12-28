<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence;

final class Post extends DTO
{
    public Evidence $evidence;

    public StringMap $expand;

    public string|stdClass $metadata;

    public bool $submit;
}
