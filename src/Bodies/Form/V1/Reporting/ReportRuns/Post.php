<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Reporting\ReportRuns;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'parameters' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'report_type',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Parameters specifying how the report should be run. Different Report Types have different required and optional parameters, listed in the [API Access to Reports](https://docs.stripe.com/reporting/statements/api) documentation.
     */
    public \StripeSDK\DTOs\V1\Reporting\ReportRuns\Post\ReportRunsParametersDTO $parameters;
    /**
     * The ID of the [report type](https://docs.stripe.com/reporting/statements/api#report-types) to run, such as `"balance.summary.1"`.
     */
    public string $report_type;
}
