<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\InvoiceRenderingTemplateStatus;

final class InvoiceRenderingTemplate extends DTO
{
    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $nickname;

    #[Wire('object')]
    public const string OBJECT = 'invoice_rendering_template';

    #[Required]
    public InvoiceRenderingTemplateStatus $status;

    #[Required]
    public int $version;
}
