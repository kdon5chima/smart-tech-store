<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    // Changes the sidebar icon to a professional shopping bag
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Inventory Details')
                    ->description('Provide the essential specs and pricing for this item.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g. MacBook Pro M3 or HP EliteBook'),

                        Forms\Components\Select::make('brand')
                            ->options([
                                'apple' => 'Apple',
                                'hp' => 'HP',
                                'dell' => 'Dell',
                                'samsung' => 'Samsung',
                                'lenovo' => 'Lenovo',
                            ])
                            ->required()
                            ->searchable(),

                        Forms\Components\TextInput::make('price')
                            ->numeric()
                            ->prefix('₦') // Sets the local Naira symbol
                            ->required(),

                        Forms\Components\TextInput::make('stock')
                            ->label('In Stock')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        Forms\Components\Select::make('category')
                            ->options([
                                'laptop' => 'Laptop',
                                'smartphone' => 'Smartphone',
                                'tablet' => 'Tablet',
                                'accessory' => 'Accessory',
                            ])
                            ->required(),
                            
                Forms\Components\FileUpload::make('thumbnail')
                            ->image() // Restricts to image files only
                            ->directory('product-thumbnails') // Organizes your XAMPP folder
                            ->imageEditor() // Allows you to crop photos of laptops
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('description')
                            ->columnSpanFull()
                            ->placeholder('Enter technical specifications here...'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
Tables\Columns\ImageColumn::make('thumbnail')
    ->label('Photo')
    ->circular(), // Makes the tech photos look modern and round
                Tables\Columns\TextColumn::make('brand')
                    ->badge() // Makes brands look like professional tags
                    ->color('info')
                    ->searchable(),

                Tables\Columns\TextColumn::make('price')
                    ->money('NGN') // Formats as ₦500,000.00
                    ->sortable(),

                Tables\Columns\TextColumn::make('stock')
                    ->label('Qty')
                    ->sortable(),

                Tables\Columns\TextColumn::make('category')
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('brand')
                    ->options([
                        'apple' => 'Apple',
                        'hp' => 'HP',
                        'dell' => 'Dell',
                        'samsung' => 'Samsung',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}