<?php

namespace App\Providers;

use App\Models\Ticket;
use App\Models\TicketReply;
use App\Policies\TicketPolicy;
use App\Policies\TicketReplyPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::policy(TicketReply::class, TicketReplyPolicy::class);

        \Illuminate\Database\Eloquent\Relations\Relation::morphMap([
            'client' => \App\Models\Client::class,
            'project' => \App\Models\Project::class,
            'portfolio' => \App\Models\Portfolio::class,
            'user' => \App\Models\User::class,
            'ticket' => \App\Models\Ticket::class,
            'note' => \App\Models\Note::class,
            'task' => \App\Models\Task::class,
            'attachment' => \App\Models\Attachment::class,
        ]);
    }
}
