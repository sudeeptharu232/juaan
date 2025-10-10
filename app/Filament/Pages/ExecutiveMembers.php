<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;

use Filament\Notifications\Notification;
use App\Models\Setting;
use Filament\Actions;

class ExecutiveMembers extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static string $view = 'filament.pages.founder';
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Executive Members';


    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'executive_members')->first();

        if ($saved && $saved->value) {
            $this->form->fill(json_decode($saved->value, true));
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')->label('Title')->required(),
                TextInput::make('subtitle')->label('Subtitle'),
                Repeater::make('members')
                    ->label('Executive Members')
                    ->schema([
                        TextInput::make('name')->label('Name')->required(),
                        TextInput::make('designation')->label('Designation')->required(),
                        FileUpload::make('image')
                            ->label('Profile Image')
                            ->image()
                            ->directory('executives')
                            ->maxSize(2048),
                        TextInput::make('email')->label('Email')->email(),
                        TextInput::make('phone')->label('Phone'),
                        TextInput::make('location')->label('Location'),
                         DatePicker::make('term_start')->label('Term Start')
                                    ->required()
                                    ->displayFormat('F d, Y'),
                         DatePicker::make('term_end')->label('Term End')
                                    ->displayFormat('F d, Y'),
                        TextInput::make('organization')->label('Organization'),
                        TextInput::make('education')->label('Education'),
                        TextInput::make('experience')->label('Experience'),
                        TextInput::make('specialization')->label('Specialization'),
                        Textarea::make('description')->label('Description')->rows(3),
                        Repeater::make('responsibilities')
                            ->label('Responsibilities')
                            ->schema([
                                TextInput::make('responsibility')->label('Responsibility')->required(),
                            ])
                            ->columns(1)
                            ->minItems(1),
                    ])
                    ->columns(1)
                    ->minItems(1)
                    ->createItemButtonLabel('Add Executive Member'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'executive_members'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Executive members saved successfully!')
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
                ->keyBindings(['mod+s']),
        ];
    }
}
