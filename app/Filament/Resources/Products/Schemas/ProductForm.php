<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(___('Product Information'))
                    ->description(___('Basic product details and categorization'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(___('Product Name'))
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText(___('Enter a unique product name')),

                        Forms\Components\Textarea::make('description')
                            ->label(___('Description'))
                            ->maxLength(1000)
                            ->rows(3)
                            ->helperText(___('Detailed product description')),

                        Forms\Components\Select::make('category_id')
                            ->label(___('Category'))
                            ->relationship('categoryModel', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->helperText(___('Select a category from the categories list')),
                    ])->columns(1),

                Section::make(___('Pricing & Inventory'))
                    ->description(___('Product pricing and stock management'))
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label(___('Selling Price'))
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->step(0.01)
                            ->helperText(___('Customer-facing price')),

                        Forms\Components\TextInput::make('cost_price')
                            ->label(___('Cost Price'))
                            ->numeric()
                            ->prefix('$')
                            ->step(0.01)
                            ->helperText(___('Internal cost for profit calculation')),

                        Forms\Components\TextInput::make('available')
                            ->label(___('Stock Quantity'))
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->helperText(___('Available quantity in stock')),

                        Forms\Components\TextInput::make('preparation_time')
                            ->label(___('Preparation Time'))
                            ->numeric()
                            ->suffix(___('minutes'))
                            ->default(15)
                            ->minValue(1)
                            ->helperText(___('Time needed to prepare this item')),
                    ])->columns(2),

                Section::make(___('Media & Status'))
                    ->description(___('Product images and availability settings'))
                    ->schema([
                        Forms\Components\TextInput::make('image_url')
                            ->label(___('Image URL'))
                            ->url()
                            ->maxLength(500)
                            ->helperText(___('Product image URL for display')),

                        Forms\Components\Toggle::make('is_active')
                            ->label(___('Active Status'))
                            ->required()
                            ->default(true)
                            ->helperText(___('Inactive products are hidden from customers')),
                    ])->columns(2),
            ]);
    }
}
