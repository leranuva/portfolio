<?php

namespace App\Filament\Resources\ProjectDemos\Pages;

use App\Filament\Resources\ProjectDemos\ProjectDemoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProjectDemo extends EditRecord
{
    protected static string $resource = ProjectDemoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
