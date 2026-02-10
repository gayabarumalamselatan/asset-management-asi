<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class MetabaseDashboard extends Widget
{
    protected string $view = 'filament.widgets.metabase-dashboard';

    protected int|string|array $columnSpan = 'full';
}
