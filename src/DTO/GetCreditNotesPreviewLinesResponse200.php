<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetCreditNotesPreviewLinesResponse200Data;

final class GetCreditNotesPreviewLinesResponse200 extends DTO
{
    #[Required]
    public GetCreditNotesPreviewLinesResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
