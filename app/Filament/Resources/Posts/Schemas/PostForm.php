<?php

namespace App\Filament\Resources\Posts\Schemas;

use DateTime;
use App\Helpers\AuthUser;
use App\PostTypeEnum;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieTagsInput;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->columnSpanFull()
                    ->required(),
                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull()
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('posts')
                    ->fileAttachmentsVisibility('public'),
                SpatieTagsInput::make('tags'),
                Select::make('tipe')
                    ->live()
                    ->options(PostTypeEnum::class),
                DateTimePicker::make('post_date')
                    ->hidden(fn($livewire) : bool => ($livewire->data['tipe'] == "SCHEDULE" || $livewire->data['tipe'] == "PUBLISH") ? false : true),
                Hidden::make('user_id')
                    ->default(fn() => AuthUser::getId()),
                Hidden::make('post_id')
                    ->default(fn() : string => Str::uuid()),
                FileUpload::make('thumbnail')
                    ->disk('public')
                    ->visibility('public')
                    ->directory('thumbnails')
                    ->maxSize(1024)
                    ->required()
                    ->columnSpanFull()
                    ->image()
                    ->imageEditor()

            ]);
    }
}
