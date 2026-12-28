<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\NoValidAuthorization;

use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    public string $additional_documentation;

    public string $explanation;
}
