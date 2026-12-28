<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Transfer;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TransferReversalArray;

final class Reversals extends DTO
{
    #[Required]
    public TransferReversalArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
