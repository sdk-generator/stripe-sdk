<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\SourceTransactions\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\SourceTransactionArray;

final class Response200 extends DTO
{
    #[Required]
    public SourceTransactionArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
