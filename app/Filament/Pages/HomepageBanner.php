<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Actions;
use Filament\Notifications\Notification;
use Livewire\WithFileUploads;
use App\Models\Setting;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Facades\Storage;


class HomepageBanner extends Page implements HasForms
{
    use InteractsWithForms;
    use WithFileUploads;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static string $view = 'filament.pages.homepage-banner';
    protected static ?string $navigationLabel = 'Homepage Banners';

    public array $formData = [];
    public array $homepage_banners = [];

    public function mount(): void
    {

        $banners = Setting::where('key', 'homepage_banners')->value('value');

        if (is_string($banners)) {
            $this->homepage_banners = json_decode($banners, true) ?: [];
        } elseif (is_array($banners)) {
            $this->homepage_banners = $banners;
        } else {
            $this->homepage_banners = [];
        }

        $this->form->fill([
            'homepage_banners' => $this->homepage_banners,
        ]);
    }

    public function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Repeater::make('homepage_banners')
                    ->label('Homepage Banners')
                    ->collapsible()
                    ->reorderable()
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Banner Image')
                            ->image()
                            ->directory('banners')
                            ->required()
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

                                if ($filePath && Storage::disk('public')->exists($filePath)) {
                                    Storage::disk('public')->delete($filePath);
                                }
                            }),
                    ])
                    ->maxItems(10)
                    ->columns(1),
            ])
            ->statePath('formData');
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

    public function save(): void
    {
        // Here you would save $this->formData['banners'] to storage or DB
        $data = $this->form->getState();

        $this->homepage_banners = $data['homepage_banners'] ?? [];

        if (!is_array($this->homepage_banners)) {
            $this->homepage_banners = [];
        }

        Setting::updateOrCreate(
            ['key' => 'homepage_banners'],
            ['value' => json_encode($this->homepage_banners)]
        );

        Notification::make()
            ->title('Banners uploaded successfully!')
            ->success()
            ->send();
    }
}
