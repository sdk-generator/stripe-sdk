<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Individual;

/**
 * individual_relationship_specs
 */
final class IndividualRelationshipDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'title' => [
            'maxLength' => 5000,
        ],
    ];

    public bool $director;
    public bool $executive;
    public bool $owner;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Individual\Relationship\PercentOwnershipDTO $percent_ownership;
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'director' => is_bool($value) ? $this->director = $value : parent::assignMember($name, $value),
            'executive' => is_bool($value) ? $this->executive = $value : parent::assignMember($name, $value),
            'owner' => is_bool($value) ? $this->owner = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
