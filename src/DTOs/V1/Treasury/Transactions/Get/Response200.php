<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\Transactions\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Treasury\TransactionArray;

final class Response200 extends DTO
{
    #[Required]
    public TransactionArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
