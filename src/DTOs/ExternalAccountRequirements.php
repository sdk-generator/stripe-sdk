<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * ExternalAccountRequirements
 */
final class ExternalAccountRequirements extends \SDKGenerator\Runtime\DTO
{
    /**
     * Fields that need to be resolved to keep the external account enabled. If not resolved by `current_deadline`, these fields will appear in `past_due` as well, and the account is disabled.
     */
    public ?\StripeSDK\Collections\StringMaxLength5000Array $currently_due;
    /**
     * Fields that are `currently_due` and need to be collected again because validation or verification failed.
     */
    public ?\StripeSDK\Collections\Account\RequirementsErrorArray $errors;
    /**
     * Fields that haven't been resolved by `current_deadline`. These fields need to be resolved to enable the external account.
     */
    public ?\StripeSDK\Collections\StringMaxLength5000Array $past_due;
    /**
     * Fields that are being reviewed, or might become required depending on the results of a review. If the review fails, these fields can move to `eventually_due`, `currently_due`, `past_due` or `alternatives`. Fields might appear in `eventually_due`, `currently_due`, `past_due` or `alternatives` and in `pending_verification` if one verification fails but another is still pending.
     */
    public ?\StripeSDK\Collections\StringMaxLength5000Array $pending_verification;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currently_due' => $value === null ? $this->currently_due = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->currently_due = $list : parent::assignMember($name, $value)),
            'errors' => $value === null || (is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass)) ? $this->errors = $value === null ? null : new \StripeSDK\Collections\Account\RequirementsErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \StripeSDK\DTOs\Account\RequirementsError::class)) : parent::assignMember($name, $value),
            'past_due' => $value === null ? $this->past_due = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->past_due = $list : parent::assignMember($name, $value)),
            'pending_verification' => $value === null ? $this->pending_verification = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->pending_verification = $list : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
