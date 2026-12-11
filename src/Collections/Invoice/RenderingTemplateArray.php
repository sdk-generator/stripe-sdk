<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Invoice;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Invoice\RenderingTemplate> */
final class RenderingTemplateArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Invoice\RenderingTemplate::class;
}
