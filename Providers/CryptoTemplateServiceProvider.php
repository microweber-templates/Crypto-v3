<?php

namespace Templates\Crypto\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class CryptoTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Crypto';

    protected string $moduleNameLower = 'crypto';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
