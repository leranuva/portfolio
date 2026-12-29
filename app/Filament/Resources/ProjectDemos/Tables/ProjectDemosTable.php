<?php

namespace App\Filament\Resources\ProjectDemos\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectDemosTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('order')->columns([
            TextColumn::make('title')->label(__('project_demos.admin.title'))->searchable(),
            TextColumn::make('project.title')->label(__('project_demos.admin.project_id'))->searchable(),
            TextColumn::make('type')->label(__('project_demos.admin.type'))->formatStateUsing(fn (string $state) => __('project_demos.types.'.$state)),
            IconColumn::make('featured')->label(__('project_demos.admin.featured'))->boolean(),
            TextColumn::make('order')->label(__('project_demos.admin.order'))->sortable(),
            TextColumn::make('published_at')->label(__('project_demos.admin.published_at'))->dateTime()->sortable(),
        ])->recordActions([EditAction::make()]);
    }
}
