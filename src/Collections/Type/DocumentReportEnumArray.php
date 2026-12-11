<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Type;

/** @extends \TypedArray\TypedArray<\StripeSDK\Enums\Type\DocumentReportEnum> */
final class DocumentReportEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\Enums\Type\DocumentReportEnum::class;
}
