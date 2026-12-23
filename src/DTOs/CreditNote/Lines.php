<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\CreditNote;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CreditNoteLinesData;

final class Lines extends DTO
{
    #[Required]
    public CreditNoteLinesData $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
