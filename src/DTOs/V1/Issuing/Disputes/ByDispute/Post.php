<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence;

final class Post extends DTO
{
    public int $amount;

    public Evidence $evidence;

    public StringMap $expand;

    public string|stdClass $metadata;
}
