<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SourceMandateNotificationAcssDebitData extends DTO
{
    #[Length(max: 5000)]
    public string $statement_descriptor;
}
