<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\InvoiceRenderingTemplates\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\InvoiceRenderingTemplateArray;

final class Response200 extends DTO
{
    #[Required]
    public InvoiceRenderingTemplateArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
