<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeWechat extends DTO
{
    public string $prepay_id;

    public ?string $qr_code_url;

    public string $statement_descriptor;
}
