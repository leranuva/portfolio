<?php

namespace App\Filament\Resources\ProjectDemos\Schemas;

use App\Models\ProjectDemo;
use App\Services\ProjectDemoPresentation;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectDemoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('project_id')->label(__('project_demos.admin.project_id'))->relationship('project', 'title')->searchable()->required(),
            TextInput::make('title')->label(__('project_demos.admin.title'))->required()->maxLength(255),
            Select::make('type')->label(__('project_demos.admin.type'))->options(array_combine(ProjectDemo::TYPES, array_map(fn ($type) => __('project_demos.types.'.$type), ProjectDemo::TYPES)))->required(),
            Textarea::make('description')->label(__('project_demos.admin.description'))->maxLength(4000)->columnSpanFull(),
            self::image('cover'),
            self::image('screenshots')->multiple()->maxFiles(8)->reorderable()->columnSpanFull(),
            TextInput::make('url')->label(__('project_demos.admin.url'))->url()->maxLength(2048),
            TextInput::make('video_url')->label(__('project_demos.admin.video_url'))->url()->maxLength(2048),
            Textarea::make('instructions')->label(__('project_demos.admin.instructions'))->maxLength(4000)->columnSpanFull(),
            Textarea::make('features')->label(__('project_demos.admin.features'))->maxLength(4000)->columnSpanFull(),
            Toggle::make('featured')->label(__('project_demos.admin.featured'))->default(false),
            Toggle::make('isolated_verified')->label(__('project_demos.admin.isolated_verified'))->default(false),
            TextInput::make('order')->label(__('project_demos.admin.order'))->integer()->minValue(0)->maxValue(2147483647)->default(0)->required(),
            DateTimePicker::make('published_at')->label(__('project_demos.admin.published_at'))->helperText(__('project_demos.admin.publication_help')),
        ]);
    }

    private static function image(string $name): FileUpload
    {
        return FileUpload::make($name)
            ->label(__('project_demos.admin.'.$name))
            ->disk('local')
            ->directory('project-demos')
            ->visibility('private')
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(4096)
            ->preventFilePathTampering()
            ->getUploadedFileUsing(fn (string $file, ?ProjectDemo $record): ?array => ProjectDemoPresentation::previewFile($record, $file));
    }
}
