<?php

namespace App\Filament\Resources\CvJobs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CvJobForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Job')
                    ->icon(Heroicon::OutlinedBriefcase)
                    ->schema([
                        TextInput::make('title')
                            ->label('Stilling')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('company')
                            ->label('Virksomhed')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('location')
                            ->label('Lokation')
                            ->maxLength(255),
                        DatePicker::make('start_date')
                            ->label('Startdato')
                            ->required()
                            ->native(false)
                            ->displayFormat('M Y')
                            ->closeOnDateSelection(),
                        Toggle::make('is_current')
                            ->label('Nuværende stilling')
                            ->live(),
                        DatePicker::make('end_date')
                            ->label('Slutdato')
                            ->native(false)
                            ->displayFormat('M Y')
                            ->closeOnDateSelection()
                            ->hidden(fn (Get $get): bool => (bool) $get('is_current')),
                        TextInput::make('sort_order')
                            ->label('Sortering')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        Toggle::make('is_published')
                            ->label('Publiceret')
                            ->default(true),
                        RichEditor::make('description')
                            ->label('Beskrivelse')
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'link',
                                'bulletList',
                                'orderedList',
                                'undo',
                                'redo',
                            ]),
                    ])
                    ->columns(2),
            ]);
    }
}
