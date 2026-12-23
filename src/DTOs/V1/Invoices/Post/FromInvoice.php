<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class FromInvoice extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'revision';

    #[Required, Length(max: 5000)]
    public string $invoice;
}
