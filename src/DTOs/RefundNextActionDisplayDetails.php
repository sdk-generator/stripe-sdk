<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RefundNextActionDisplayDetails extends DTO
{
    #[Required]
    public EmailSent $email_sent;

    #[Required]
    public int $expires_at;
}
