<?php

namespace App\Providers;

use App\Interfaces\CommentInterface;
use App\Interfaces\IssueInterface;
use App\Interfaces\ProjectInterface;
use App\Interfaces\TagInterface;
use App\Repositories\CommentRepository;
use App\Repositories\IssueRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\TagRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ProjectInterface::class, ProjectRepository::class);
        $this->app->bind(IssueInterface::class, IssueRepository::class);
        $this->app->bind(TagInterface::class, TagRepository::class);
        $this->app->bind(CommentInterface::class, CommentRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
