<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use App\Models\Setting;
use Filament\Notifications\Notification;
use Filament\Actions;

class Gallery extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'Gallery';
    protected static string $view = 'filament.pages.founder';

    public ?array $data = [];

    public function mount(): void
    {
        $saved = Setting::where('key', 'gallery')->first();

        if ($saved && $saved->value) {
            $this->form->fill(json_decode($saved->value, true));
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')->label('Title')->required(),
                Repeater::make('images')
                    ->label('Gallery Images')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Image')
                            ->directory('images/gallery')
                            ->image()
                            ->maxSize(2048)
                            ->enableOpen()
                            ->enableDownload()
                            ->deleteUploadedFileUsing(function ($file) {
                                $filePath = null;

                                if (is_string($file)) {
                                    $filePath = $file;
                                } elseif (is_array($file)) {
                                    $filePath = reset($file);
                                    if (is_array($filePath)) {
                                        $filePath = reset($filePath);
                                    }
                                }

                                if ($filePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($filePath)) {
                                    \Illuminate\Support\Facades\Storage::disk('public')->delete($filePath);
                                }
                            }),
                        TextInput::make('alt')
                            ->label('Alt Text')
                            ->required(),
                        Textarea::make('caption')
                            ->label('Caption')
                            ->rows(2)
                            ->nullable(),
                    ])
                    ->orderable()
                    ->addActionLabel('Add Image'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::updateOrCreate(
            ['key' => 'gallery'],
            ['value' => json_encode($data)]
        );

        Notification::make()
            ->title('Gallery saved successfully!')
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
