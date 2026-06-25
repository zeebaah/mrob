<?php

namespace App\Filament\Pages;

use App\Models\AboutPage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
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

class ManageAbout extends Page
{
    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?string $navigationLabel = 'Om mig';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Om mig';

    public function mount(): void
    {
        $this->fillForm();
    }

    protected function fillForm(): void
    {
        $about = AboutPage::current();

        $this->form->fill([
            'heading' => $about->heading,
            'content' => $about->content,
            'image' => $about->image ? [$about->image] : [],
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $image = $data['image'] ?? [];
        $imagePath = is_array($image) ? ($image[0] ?? null) : $image;

        AboutPage::current()->update([
            'heading' => $data['heading'],
            'content' => $data['content'],
            'image' => $imagePath,
        ]);

        Notification::make()
            ->title('Om mig er gemt')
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
                Section::make('Om mig')
                    ->description('Teksten vises i "Om mig"-sektionen på forsiden.')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        TextInput::make('heading')
                            ->label('Overskrift')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('image')
                            ->label('Billede')
                            ->image()
                            ->disk('public')
                            ->directory('about')
                            ->maxSize(4096)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Indhold')
                            ->required()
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
        return 'Om mig';
    }
}
