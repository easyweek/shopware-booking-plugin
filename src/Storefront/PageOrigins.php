<?php declare(strict_types=1);

namespace EasyWeek\Booking\Storefront;

use Symfony\Contracts\Service\ResetInterface;

/**
 * Booking hosts used by the page of the current request: one loader per page, and the hosts a CSP has to allow.
 */
final class PageOrigins implements ResetInterface
{
    /**
     * @var array<string, true>
     */
    private array $origins = [];

    private bool $loaderClaimed = false;

    public function add(string $origin): void
    {
        $this->origins[$origin] = true;
    }

    /**
     * @return list<string>
     */
    public function all(): array
    {
        return array_keys($this->origins);
    }

    /**
     * True for the first caller only: that one prints the loader script.
     */
    public function claimLoader(): bool
    {
        if ($this->loaderClaimed) {
            return false;
        }

        $this->loaderClaimed = true;

        return true;
    }

    public function reset(): void
    {
        $this->origins = [];
        $this->loaderClaimed = false;
    }
}
