<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\MerchandiseNotAsDescribed;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Issuing\Disputes\ByDispute\Post\Evidence\MerchandiseNotAsDescribed\Option1ReturnStatus;

final class Option1 extends DTO
{
    public string $additional_documentation;

    public string $explanation;

    public int|string $received_at;

    public string $return_description;

    public Option1ReturnStatus $return_status;

    public int|string $returned_at;
}
