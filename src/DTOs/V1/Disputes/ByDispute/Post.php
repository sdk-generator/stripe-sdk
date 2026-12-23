<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Disputes\ByDispute;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Disputes\ByDispute\Post\Evidence;

final class Post extends DTO
{
    public Evidence $evidence;

    public StringMap $expand;

    public string|stdClass $metadata;

    public bool $submit;
}
