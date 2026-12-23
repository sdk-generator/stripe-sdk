<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class DestinationPaymentMethodData extends DTO
{
    public string $financial_account;

    #[Wire('type')]
    public const string TYPE = 'financial_account';
}
