<?php

namespace App\Filament\Resources\ProjectDemos\Pages;

use App\Filament\Resources\ProjectDemos\ProjectDemoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProjectDemos extends ListRecords
{
    protected static string $resource = ProjectDemoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
