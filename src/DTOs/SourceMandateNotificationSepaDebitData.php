<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SourceMandateNotificationSepaDebitData extends DTO
{
    #[Length(max: 5000)]
    public string $creditor_identifier;

    #[Length(max: 5000)]
    public string $last4;

    #[Length(max: 5000)]
    public string $mandate_reference;
}
