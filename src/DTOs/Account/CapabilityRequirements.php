<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Account;

/**
 * AccountCapabilityRequirements
 */
final class CapabilityRequirements extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currently_due',
        'errors',
        'eventually_due',
        'past_due',
        'pending_verification',
    ];

    /**
     * Fields that are due and can be resolved by providing the corresponding alternative fields instead. Multiple alternatives can reference the same `original_fields_due`. When this happens, any of these alternatives can serve as a pathway for attempting to resolve the fields. Additionally, providing `original_fields_due` again also serves as a pathway for attempting to resolve the fields.
     */
    public ?\StripeSDK\Collections\Account\RequirementsAlternativeArray $alternatives;
    /**
     * The date by which all required account information must be both submitted and verified. This includes fields listed in `currently_due` as well as those in `pending_verification`. If any required information is missing or unverified by this date, the account may be disabled. Note that `current_deadline` may change if additional `currently_due` requirements are requested.
     * Format: unix-time
     */
    public ?int $current_deadline;
    /**
     * Fields that need to be resolved to keep the capability enabled. If not resolved by `current_deadline`, these fields will appear in `past_due` as well, and the capability is disabled.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $currently_due;
    /**
     * Description of why the capability is disabled. [Learn more about handling verification issues](https://docs.stripe.com/connect/handling-api-verification).
     */
    public ?\StripeSDK\Enums\DisabledReason\CapabilityFutureRequirementsEnum $disabled_reason;
    /**
     * Fields that are `currently_due` and need to be collected again because validation or verification failed.
     */
    public \StripeSDK\Collections\Account\RequirementsErrorArray $errors;
    /**
     * Fields you must collect when all thresholds are reached. As they become required, they appear in `currently_due` as well, and `current_deadline` becomes set.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $eventually_due;
    /**
     * Fields that haven't been resolved by `current_deadline`. These fields need to be resolved to enable the capability on the account.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $past_due;
    /**
     * Fields that are being reviewed, or might become required depending on the results of a review. If the review fails, these fields can move to `eventually_due`, `currently_due`, `past_due` or `alternatives`. Fields might appear in `eventually_due`, `currently_due`, `past_due` or `alternatives` and in `pending_verification` if one verification fails but another is still pending.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $pending_verification;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'alternatives' => $value === null || (is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass)) ? $this->alternatives = $value === null ? null : new \StripeSDK\Collections\Account\RequirementsAlternativeArray(\SDKGenerator\Runtime\Hydrator::models($value, \StripeSDK\DTOs\Account\RequirementsAlternative::class)) : parent::assignMember($name, $value),
            'current_deadline' => $value === null || is_int($value) ? $this->current_deadline = $value : parent::assignMember($name, $value),
            'currently_due' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->currently_due = $list : parent::assignMember($name, $value),
            'disabled_reason' => $value === null || is_string($value) ? $this->disabled_reason = $value === null ? null : \StripeSDK\Enums\DisabledReason\CapabilityFutureRequirementsEnum::from($value) : parent::assignMember($name, $value),
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \StripeSDK\Collections\Account\RequirementsErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \StripeSDK\DTOs\Account\RequirementsError::class)) : parent::assignMember($name, $value),
            'eventually_due' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->eventually_due = $list : parent::assignMember($name, $value),
            'past_due' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->past_due = $list : parent::assignMember($name, $value),
            'pending_verification' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->pending_verification = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
