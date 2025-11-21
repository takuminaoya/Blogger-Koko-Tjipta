<?php

namespace App\Filament\Resources\Posts\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use BackedEnum;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';
    protected static string|BackedEnum|null $icon = Heroicon::ChatBubbleLeft;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('konten')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('konten')
            ->columns([
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('konten')
                    ->searchable(),
                TextColumn::make('verified')
                    ->badge()
                    ->formatStateUsing(fn($state): string => $state == 1 ? 'Terverifikasi' : 'Belum Terverifikasi')
                    ->color(
                        fn($state) => $state == 1 ? Color::Amber : Color::Red
                    )->icon(
                        fn($state) => $state == 1 ? Heroicon::Check : Heroicon::XMark
                    ),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->schema([
                        Hidden::make('comment_id')
                            ->default(fn(): string => Str::uuid()),
                        TextInput::make('email')
                            ->email()
                            ->required(),
                        Textarea::make('konten')
                            ->columnSpanFull()
                            ->required()
                    ])
                    ->icon(Heroicon::Plus),
            ])
            ->recordActions([])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->icon(Heroicon::Trash),
                ]),
            ]);
    }
}
