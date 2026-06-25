<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Projekt')
                    ->icon(Heroicon::OutlinedRectangleStack)
                    ->schema([
                        TextInput::make('title')
                            ->label('Titel')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                                if (blank($get('slug'))) {
                                    $set('slug', Str::slug($state ?? ''));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('URL-sti')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Bruges i linket: /projekter/din-sti'),
                        TextInput::make('status')
                            ->label('Status')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('Aktiv, Kommer snart ...'),
                        TextInput::make('sort_order')
                            ->label('Sortering')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        Toggle::make('is_published')
                            ->label('Publiceret')
                            ->default(true),
                    ])
                    ->columns(2),
                Section::make('Genvej på forsiden')
                    ->description('Det lille kort med billede, titel og kort beskrivelse.')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->schema([
                        Textarea::make('description')
                            ->label('Kort beskrivelse')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('tile_image')
                            ->label('Billede til genvej')
                            ->image()
                            ->disk('public')
                            ->directory('projects/tiles')
                            ->maxSize(4096)
                            ->columnSpanFull(),
                    ]),
                Section::make('Projektside')
                    ->description('Den fulde side med tekst og billeder.')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        RichEditor::make('content')
                            ->label('Indhold')
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'link',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'h2',
                                'h3',
                                'undo',
                                'redo',
                            ]),
                        FileUpload::make('gallery')
                            ->label('Billeder')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->disk('public')
                            ->directory('projects/gallery')
                            ->maxSize(6144)
                            ->maxFiles(12)
                            ->columnSpanFull(),
                    ]),
                Section::make('Eksternt link')
                    ->description('Valgfrit link til det færdige projekt.')
                    ->icon(Heroicon::OutlinedLink)
                    ->schema([
                        TextInput::make('external_url')
                            ->label('Eksternt link')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://'),
                        Toggle::make('opens_in_new_tab')
                            ->label('Åbn i ny fane')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
