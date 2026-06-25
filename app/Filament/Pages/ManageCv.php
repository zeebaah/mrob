<?php

namespace App\Filament\Pages;

use App\Models\CvProfile;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class ManageCv extends Page
{
    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $navigationLabel = 'CV';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'CV';

    public function mount(): void
    {
        $this->fillForm();
    }

    protected function fillForm(): void
    {
        $cv = CvProfile::current();

        $this->form->fill([
            'heading' => $cv->heading,
            'summary' => $cv->summary,
            'skills' => $cv->skills ?? [],
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        CvProfile::current()->update([
            'heading' => $data['heading'],
            'summary' => $data['summary'],
            'skills' => $data['skills'] ?? [],
        ]);

        Notification::make()
            ->title('CV er gemt')
            ->success()
            ->send();
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('CV')
                    ->description('Kort introduktion og færdigheder til CV-siden.')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        TextInput::make('heading')
                            ->label('Overskrift')
                            ->required()
                            ->maxLength(255),
                        RichEditor::make('summary')
                            ->label('Kort om mig')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'link',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'undo',
                                'redo',
                            ]),
                        TagsInput::make('skills')
                            ->label('Færdigheder')
                            ->placeholder('Tilføj en færdighed')
                            ->reorderable()
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make([
                    Action::make('save')
                        ->label('Gem')
                        ->submit('save')
                        ->keyBindings(['mod+s']),
                ]),
            ]);
    }

    public function getTitle(): string|Htmlable
    {
        return 'CV';
    }
}
