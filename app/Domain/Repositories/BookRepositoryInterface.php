<?php

namespace App\Domain\Repositories;

use Illuminate\Support\Collection;

interface BookRepositoryInterface
{
    /**
     * Get all available books.
     */
    public function getAll(): Collection;
}
