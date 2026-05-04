<?php

namespace App\Providers;

use App\Services\IssueSummary\Contracts\IssueSummaryGenerator;
use App\Services\IssueSummary\Contracts\OptionalLlmIssueSummarizer;
use App\Services\IssueSummary\OpenAiIssueSummarizer;
use App\Services\IssueSummary\RulesBasedIssueSummarizer;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(IssueSummaryGenerator::class, RulesBasedIssueSummarizer::class);
        $this->app->singleton(OptionalLlmIssueSummarizer::class, OpenAiIssueSummarizer::class);
    }

    public function boot(): void
    {
        //
    }
}
