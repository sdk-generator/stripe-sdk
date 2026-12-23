<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SourceTypeAlipay extends DTO
{
    public ?string $data_string;

    public ?string $native_url;

    public ?string $statement_descriptor;
}
