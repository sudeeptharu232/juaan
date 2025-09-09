<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Filament\Resources\SettingResource\RelationManagers;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('key')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->live()
                    ->columnSpanFull()
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        $set('value', null);
                    })->readOnly(),

                Forms\Components\Group::make()
                    ->schema(function (Forms\Get $get) {
                        $key = $get('key');
                        if (!$key) return [];

                        return [self::getDynamicField($key)];
                    })
                    ->columnSpanFull()
                    ->live()
            ])->columns(12);
    }

    private static function getDynamicField(string $key): Forms\Components\Field
    {
        $label = ucfirst(str_replace('_', ' ', $key));

        return match (true) {
            // Image fields
            str_contains($key, 'header_logo') ||
                str_contains($key, 'footer_logo')
            // ||
            // str_contains($key, 'logo') ||
            // str_contains($key, 'image') ||
            // str_contains($key, 'favicon')
            =>
            Forms\Components\FileUpload::make('value')
                ->label($label)
                ->image()
                ->disk('public')
                ->directory('settings')
                ->visibility('public')
                ->maxSize(8192)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp']),

            // Rich text fields
            str_contains($key, 'about_page_description')
            // ||
            // str_contains($key, 'policy') ||
            // str_contains($key, 'terms')
            =>
            Forms\Components\RichEditor::make('value')
                ->label($label)
                ->toolbarButtons([
                    'bold',
                    'italic',
                    'underline',
                    'link',
                    'bulletList',
                    'orderedList',
                    'h2',
                    'h3'
                ])
                ->columnSpanFull(),

            // Textarea fields
            str_contains($key, 'hero_description') ||
                str_contains($key, 'footer_description') || str_contains($key, 'address')
            // ||
            // str_contains($key, 'subtitle') ||
            // str_contains($key, 'meta') ||
            // str_contains($key, 'excerpt')
            =>
            Forms\Components\Textarea::make('value')
                ->label($label)
                ->rows(3)
                ->columnSpanFull(),

            // Map URL fields
            str_contains($key, 'map') =>
            Forms\Components\Textarea::make('value')
                ->label($label)
                ->placeholder('https://www.google.com/maps/embed?pb=...')
                ->helperText('Enter the Google Maps embed URL')
                ->rows(4)
                ->required()
                ->columnSpanFull(),

            // // Toggle fields
            // str_contains($key, 'enable') ||
            // str_contains($key, 'show') ||
            // str_contains($key, 'active') ||
            // str_contains($key, 'maintenance') ||
            // str_contains($key, 'status') =>
            //     Forms\Components\Toggle::make('value')
            //         ->label($label)
            //         ->default(false),

            // // Color fields
            // str_contains($key, 'color') =>
            //     Forms\Components\ColorPicker::make('value')
            //         ->label($label),

            // // Email fields
            // str_contains($key, 'email') =>
            //     Forms\Components\TextInput::make('value')
            //         ->label($label)
            //         ->email()
            //         ->required(),

            // // URL fields
            // str_contains($key, 'url') ||
            // str_contains($key, 'link') =>
            //     Forms\Components\TextInput::make('value')
            //         ->label($label)
            //         ->url()
            //         ->required(),

            // // Number fields
            // str_contains($key, 'count') ||
            // str_contains($key, 'limit') ||
            // str_contains($key, 'max') ||
            // str_contains($key, 'min') ||
            // str_contains($key, 'price') =>
            //     Forms\Components\TextInput::make('value')
            //         ->label($label)
            //         ->numeric()
            //         ->required(),

            // // Select fields for specific keys
            // $key === 'site_language' =>
            //     Forms\Components\Select::make('value')
            //         ->label($label)
            //         ->options([
            //             'en' => 'English',
            //             'es' => 'Spanish',
            //             'fr' => 'French',
            //             'de' => 'German',
            //             'it' => 'Italian'
            //         ])
            //         ->required(),

            // $key === 'timezone' =>
            //     Forms\Components\Select::make('value')
            //         ->label($label)
            //         ->options(collect(timezone_identifiers_list())->mapWithKeys(fn($tz) => [$tz => $tz]))
            //         ->searchable()
            //         ->required(),

            // $key === 'currency' =>
            //     Forms\Components\Select::make('value')
            //         ->label($label)
            //         ->options([
            //             'USD' => 'US Dollar',
            //             'EUR' => 'Euro',
            //             'GBP' => 'British Pound',
            //             'JPY' => 'Japanese Yen',
            //             'CAD' => 'Canadian Dollar'
            //         ])
            //         ->required(),

            // Default to text input
            default =>
            Forms\Components\TextInput::make('value')
                ->label($label)
                ->required()
        };
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->whereNotIn('key', [
            'homepage_banners',
            'intro_welcome_text',
            'intro_title',
            'intro_description',
            'intro_image',
            'intro_offers_title',
            'intro_offers',
            'intro_quote',
            'intro_highlights',
            'service_welcome_text',
            'service_title',
            'service_description',
            'services'
        ]);
    }
}
