<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DishResource\Pages;
use App\Models\Dish;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

use Filament\Forms\Components\{
    TextInput,
    Textarea,
    Select,
    FileUpload,
    Grid,
    Section,
    Toggle
};

use Filament\Tables\Columns\{
    TextColumn,
    ImageColumn,
    IconColumn
};

use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Str;
use Filament\Forms\Set;

class DishResource extends Resource
{
    protected static ?string $model = Dish::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Блюда';
    protected static ?string $modelLabel = 'Блюдо';
    protected static ?string $pluralModelLabel = 'Блюда';

    /* =========================
       FORM
    ========================= */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Основное')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('Название (RU)')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set) {
                                if ($state) {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        TextInput::make('name_cn')
                            ->label('Название (CN)')
                            ->placeholder('可选 / необязательно'),
                    ]),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->helperText('Адрес страницы: /dish/{slug}'),

                    Textarea::make('description')
                        ->label('Описание')
                        ->rows(4)
                        ->columnSpanFull(),

                    FileUpload::make('image')
                        ->label('Фото блюда')
                        ->disk('public')
                        ->directory('dishes')
                        ->visibility('public')
                        ->image()
                        ->imageEditor()
                        ->maxSize(51200),
                ]),

            Section::make('Размеры и цены')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('size_small')
                            ->label('Размер 1 (например 600 ml)')
                            ->placeholder('600 ml'),

                        TextInput::make('price_small')
                            ->label('Цена 1 (₽)')
                            ->numeric()
                            ->minValue(0),
                    ]),

                    Grid::make(2)->schema([
                        TextInput::make('size_big')
                            ->label('Размер 2 (например 900 ml)')
                            ->placeholder('900 ml'),

                        TextInput::make('price_big')
                            ->label('Цена 2 (₽)')
                            ->numeric()
                            ->minValue(0),
                    ]),
                ]),

            Section::make('Категория и сортировка')
                ->schema([
                    Select::make('category_id')
                        ->label('Категория')
                        ->relationship('category', 'name')
                        ->required(),

                    TextInput::make('sort')
                        ->label('Порядок сортировки')
                        ->numeric()
                        ->default(0),
                ])
                ->columns(2),

            Section::make('Характеристики')
                ->columns(2)
                ->schema([
                    Toggle::make('is_spicy')
                        ->label('🌶 Острое'),

                    Toggle::make('is_vegan')
                        ->label('🥬 Веганское'),
                ]),
        ]);
    }

    /* =========================
       TABLE
    ========================= */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Фото')
                    ->disk('public')
                    ->square()
                    ->size(48),

                TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('category.name')
                    ->label('Категория')
                    ->sortable(),

                IconColumn::make('is_spicy')
                    ->label('🌶')
                    ->boolean(),

                IconColumn::make('is_vegan')
                    ->label('🥬')
                    ->boolean(),

                TextColumn::make('price_small')
                    ->label('Цена 1')
                    ->formatStateUsing(fn ($state, Dish $record) =>
                        $record->price_small
                            ? trim(($record->size_small ? $record->size_small . ' — ' : '') . $record->price_small . ' ₽')
                            : '—'
                    ),

                TextColumn::make('price_big')
                    ->label('Цена 2')
                    ->formatStateUsing(fn ($state, Dish $record) =>
                        $record->price_big
                            ? trim(($record->size_big ? $record->size_big . ' — ' : '') . $record->price_big . ' ₽')
                            : '—'
                    ),

                TextColumn::make('sort')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('slug')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Обновлено')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Категория')
                    ->relationship('category', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort', 'asc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDishes::route('/'),
            'create' => Pages\CreateDish::route('/create'),
            'edit'   => Pages\EditDish::route('/{record}/edit'),
        ];
    }
}