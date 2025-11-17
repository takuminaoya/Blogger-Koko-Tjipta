<?php

namespace App\Filament\Resources\Posts\Tables;

use App\PostTypeEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('post_id'),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('content')
                    ->searchable()
                    ->limit(100),
                ImageColumn::make('thumbnail')
                    ->disk('public')
                    ->visibility('public'),
                TextColumn::make('tipe')
                    ->size(TextSize::Small)
                    ->badge()
            ])
            ->filters([
                SelectFilter::make('tipe')
                    ->options(PostTypeEnum::class)
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
