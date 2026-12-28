<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class EmailSent extends DTO
{
    #[Required]
    public int $email_sent_at;

    #[Required, Length(max: 5000)]
    public string $email_sent_to;
}
