<?php

namespace App\Filament\Resources\ProjectDemos;

use App\Filament\Resources\ProjectDemos\Pages\CreateProjectDemo;
use App\Filament\Resources\ProjectDemos\Pages\EditProjectDemo;
use App\Filament\Resources\ProjectDemos\Pages\ListProjectDemos;
use App\Filament\Resources\ProjectDemos\Schemas\ProjectDemoForm;
use App\Filament\Resources\ProjectDemos\Tables\ProjectDemosTable;
use App\Models\ProjectDemo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProjectDemoResource extends Resource
{
    protected static ?string $model = ProjectDemo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Demos';

    protected static ?string $modelLabel = 'demo';

    protected static ?string $pluralModelLabel = 'demos';

    public static function form(Schema $schema): Schema
    {
        return ProjectDemoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjectDemosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjectDemos::route('/'),
            'create' => CreateProjectDemo::route('/create'),
            'edit' => EditProjectDemo::route('/{record}/edit'),
        ];
    }
}
