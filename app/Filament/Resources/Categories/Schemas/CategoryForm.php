<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(___('Category Information'))
                    ->description(___('Basic category details'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(___('Category Name'))
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                if (empty($get('slug'))) {
                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                }
                            })
                            ->helperText(___('Enter the category name')),

                        Forms\Components\TextInput::make('slug')
                            ->label(___('Slug'))
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText(___('URL-friendly identifier (auto-generated from name)')),

                        Forms\Components\Textarea::make('description')
                            ->label(___('Description'))
                            ->maxLength(1000)
                            ->rows(3)
                            ->helperText(___('Category description')),

                        Forms\Components\Select::make('parent_id')
                            ->label(___('Parent Category'))
                            ->relationship('parent', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->reactive()
                            ->helperText(___('Select a parent category to make this a sub-category. Leave blank for primary category.')),

                        Forms\Components\TextInput::make('sort_order')
                            ->label(___('Sort Order'))
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->helperText(___('Lower numbers appear first')),

                        Forms\Components\Toggle::make('is_active')
                            ->label(___('Active Status'))
                            ->required()
                            ->default(true)
                            ->helperText(___('Inactive categories are hidden')),
                    ])->columnSpanFull(),
            ]);
    }
}

