<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post;

/**
 * business_profile_update_param
 *
 * The business information shown to customers in the portal.
 */
final class BusinessProfileDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'headline' => [
            'maxLength' => 60,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $headline {
        set {
            $this->assigning('headline', $value);
            $this->headline = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $privacy_policy_url;
    public string|\SDKGenerator\Runtime\Clear $terms_of_service_url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'headline' => $value === '' ? $this->headline = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->headline = $value : parent::assignMember($name, $value)),
            'privacy_policy_url' => $value === '' ? $this->privacy_policy_url = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->privacy_policy_url = $value : parent::assignMember($name, $value)),
            'terms_of_service_url' => $value === '' ? $this->terms_of_service_url = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->terms_of_service_url = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
