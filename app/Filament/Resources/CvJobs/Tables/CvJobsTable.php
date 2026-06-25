<?php

namespace App\Filament\Resources\CvJobs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CvJobsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Stilling')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('company')
                    ->label('Virksomhed')
                    ->searchable(),
                TextColumn::make('start_date')
                    ->label('Start')
                    ->date('M Y')
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Slut')
                    ->date('M Y')
                    ->placeholder('Nu')
                    ->sortable(),
                IconColumn::make('is_current')
                    ->label('Nuværende')
                    ->boolean(),
                IconColumn::make('is_published')
                    ->label('Publiceret')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->label('Sortering')
                    ->sortable(),
            ])
            ->defaultSort('start_date', 'desc')
            ->reorderable('sort_order')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
