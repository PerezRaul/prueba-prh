<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Repositories\BookRepositoryInterface;
use App\Infrastructure\Repositories\JsonBookRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            BookRepositoryInterface::class,
            JsonBookRepository::class
        );
    }
}
