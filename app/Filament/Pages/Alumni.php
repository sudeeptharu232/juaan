<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use App\Models\Setting;
use Filament\Notifications\Notification;
use Filament\Forms\Components\FileUpload;
use Filament\Actions;
use Filament\Forms\Components\Select;  

use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;



class Alumni extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.founder';
    protected static ?string $navigationLabel = 'Alumni @ Spotlight';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'alumni')->first();

        if ($saved && $saved->value) {
            $this->form->fill(json_decode($saved->value, true));
        }
    }

public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hero Section')
                    ->schema([
                        TextInput::make('hero_title')->label('Title')->required(),
                        Textarea::make('hero_subtitle')->label('Subtitle')->required(),
                    ])
                    ->columns(1),

                Section::make('Alumni Profiles')
                    ->schema([
                        Repeater::make('alumni')
                            ->schema([
                                TextInput::make('name')->label('Name')->required(),
                                TextInput::make('badge')->label('Badge')->required(),
                                TextInput::make('title')->label('Title/Position')->required(),
                                TextInput::make('graduation')->label('Class & Department')->required(),
                                Textarea::make('story')->label('Story')->required(),
                                 RichEditor::make('achievements')
                                    ->label('Our Story')
                                    ->default('The APU Alumni Association Nepal Chapter was established in 2015 ...')
                                    ->columnSpanFull(),
                                TextInput::make('connect_link')->label('Connect Link')->default('#'),
                                FileUpload::make('image')->label('Image')->image()->directory('alumni')->maxSize(2048),
                            ])
                            ->columns(1)
                    ]),

                Section::make('Nomination Section')
                    ->schema([
                        TextInput::make('nomination_heading')->label('Heading')->default('Nominate an Alumni'),
                        Textarea::make('nomination_text')->label('Text')->default('Know an APU Nepal alumni making remarkable contributions? Nominate them...'),
                        TextInput::make('nomination_link')->label('Nomination Link')->default('#'),
                    ])
            ])
            ->statePath('data');
    }



    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'alumni'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Events section saved successfully!')
            ->success()
            ->send();
    }
    public function getFormActions(): array
    {
        return [
            Actions\Action::make('save')
                ->label('Save')
                ->color('primary')
                ->submit('save')
                ->keyBindings(['mod+s'])
                ->extraAttributes([
                    'wire:loading.attr' => 'disabled',
                ]),
        ];
    }
}
