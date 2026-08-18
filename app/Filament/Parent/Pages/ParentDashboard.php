<?php

namespace App\Filament\Parent\Pages;

use Filament\Pages\Page;

class ParentDashboard extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';
    
    protected static ?string $title = 'Dashboard';
    
    protected static ?string $slug = ''; // Makes it the default page

    protected string $view = 'filament.parent.pages.parent-dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Parent\Widgets\ChildrenOverviewWidget::class,
        ];
    }
}
