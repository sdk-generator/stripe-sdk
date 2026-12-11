<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Reporting;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Reporting\ReportType> */
final class ReportTypeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Reporting\ReportType::class;
}
