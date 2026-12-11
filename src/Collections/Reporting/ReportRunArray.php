<?php

declare(strict_types=1);

namespace StripeSDK\Collections\Reporting;

/** @extends \TypedArray\TypedArray<\StripeSDK\DTOs\Reporting\ReportRun> */
final class ReportRunArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \StripeSDK\DTOs\Reporting\ReportRun::class;
}
