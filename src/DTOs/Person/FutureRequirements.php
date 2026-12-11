<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Person;

/**
 * PersonFutureRequirements
 */
final class FutureRequirements extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currently_due',
        'errors',
        'eventually_due',
        'past_due',
        'pending_verification',
    ];

    /**
     * Fields that are due and can be resolved by providing the corresponding alternative fields instead. Many alternatives can list the same `original_fields_due`, and any of these alternatives can serve as a pathway for attempting to resolve the fields again. Re-providing `original_fields_due` also serves as a pathway for attempting to resolve the fields again.
     */
    public ?\StripeSDK\Collections\Account\RequirementsAlternativeArray $alternatives;
    /**
     * Fields that need to be resolved to keep the person's account enabled. If not resolved by the account's `future_requirements[current_deadline]`, these fields will transition to the main `requirements` hash, and may immediately become `past_due`, but the account may also be given a grace period depending on the account's enablement state prior to transition.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $currently_due;
    /**
     * Fields that are `currently_due` and need to be collected again because validation or verification failed.
     */
    public \StripeSDK\Collections\Account\RequirementsErrorArray $errors;
    /**
     * Fields you must collect when all thresholds are reached. As they become required, they appear in `currently_due` as well, and the account's `future_requirements[current_deadline]` becomes set.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $eventually_due;
    /**
     * Fields that haven't been resolved by the account's `requirements.current_deadline`. These fields need to be resolved to enable the person's account. `future_requirements.past_due` is a subset of `requirements.past_due`.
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
            'currently_due' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->currently_due = $list : parent::assignMember($name, $value),
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \StripeSDK\Collections\Account\RequirementsErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \StripeSDK\DTOs\Account\RequirementsError::class)) : parent::assignMember($name, $value),
            'eventually_due' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->eventually_due = $list : parent::assignMember($name, $value),
            'past_due' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->past_due = $list : parent::assignMember($name, $value),
            'pending_verification' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->pending_verification = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
