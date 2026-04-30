<?php

namespace App\Services;

class TenantManager
{
    private ?int $restaurantId = null;
    private bool $locked = false;
    private bool $systemAdmin = false;

    public function setRestaurantId(?int $id): void
    {
        if ($this->locked) {
            throw new \RuntimeException('Tenant context already locked.');
        }
        $this->restaurantId = $id;
    }

    public function setSystemAdmin(bool $state = true): void
    {
        $this->systemAdmin = $state;
    }

    public function isSystemAdmin(): bool
    {
        return $this->systemAdmin;
    }

    public function getRestaurantId(): ?int
    {
        return $this->restaurantId;
    }

    public function hasRestaurant(): bool
    {
        return $this->restaurantId !== null;
    }

    public function requireRestaurantId(): int
    {
        if (!$this->restaurantId) {
            throw new \RuntimeException('Tenant context not set.');
        }
        return $this->restaurantId;
    }

    public function lock(): void
    {
        $this->locked = true;
    }

    public function reset(): void
    {
        $this->restaurantId = null;
        $this->systemAdmin = false;
        $this->locked = false;
    }
}
