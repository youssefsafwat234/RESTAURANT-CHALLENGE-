<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatusEnum;
use App\Models\Branch;
use App\Models\Product;
use App\Models\User;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(___('Order Information'))
                    ->description(___('Basic order details and branch assignment'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(___('Order Name'))
                            ->required()
                            ->maxLength(255)
                            ->helperText(___('Enter a unique identifier for this order')),

                        Forms\Components\Select::make('branch_id')
                            ->label(___('Branch'))
                            ->options(Branch::active()->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->helperText(___('Select the branch handling this order')),

                        Forms\Components\Select::make('user_id')
                            ->label(___('User'))
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->helperText(___('Select a registered user (optional)')),

                        Forms\Components\Select::make('status')
                            ->label(___('Status'))
                            ->options(OrderStatusEnum::getStatuses())
                            ->default(OrderStatusEnum::PENDING->value)
                            ->required()
                            ->helperText(___('Current order status')),
                    ])->columns(2),

                Section::make(___('Customer Information'))
                    ->description(___('Customer contact details (required if user is not selected)'))
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->label(___('Customer Name'))
                            ->maxLength(255)
                            ->helperText(___('Full name of the customer (leave blank if user is selected)')),

                        Forms\Components\TextInput::make('customer_email')
                            ->label(___('Customer Email'))
                            ->email()
                            ->maxLength(255)
                            ->helperText(___('Customer email address for notifications')),

                        Forms\Components\TextInput::make('customer_phone')
                            ->label(___('Customer Phone'))
                            ->tel()
                            ->maxLength(20)
                            ->helperText(___('Customer contact number')),
                    ])->columns(3),

                Section::make(___('Products'))
                    ->description(___('Add products to this order'))
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship('items')
                            ->schema([
                                Forms\Components\Select::make('product_id')
                                    ->label(___('Product'))
                                    ->options(Product::active()->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        $product = Product::find($state);
                                        if ($product) {
                                            $set('price', $product->price);
                                        }
                                    }),

                                Forms\Components\TextInput::make('quantity')
                                    ->label(___('Quantity'))
                                    ->numeric()
                                    ->required()
                                    ->default(1)
                                    ->minValue(1)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $productId = $get('product_id');
                                        if ($productId && $state) {
                                            $product = Product::find($productId);
                                            if ($product) {
                                                $set('price', $product->price * $state);
                                            }
                                        }
                                    }),

                                Forms\Components\TextInput::make('price')
                                    ->label(___('Price'))
                                    ->numeric()
                                    ->required()
                                    ->prefix('$')
                                    ->step(0.01)
                                    ->disabled(),
                            ])
                            ->columns(3)
                            ->defaultItems(1)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => Product::find($state['product_id'] ?? null)?->name ?? null),
                    ]),

                Section::make(___('Order Details'))
                    ->description(___('Financial details and additional information'))
                    ->schema([
                        Forms\Components\TextInput::make('total_amount')
                            ->label(___('Total Amount'))
                            ->numeric()
                            ->prefix('$')
                            ->step(0.01)
                            ->helperText(___('Total order amount including tax and discounts')),

                        Forms\Components\TextInput::make('tax_amount')
                            ->label(___('Tax Amount'))
                            ->numeric()
                            ->prefix('$')
                            ->step(0.01)
                            ->helperText(___('Tax amount applied to this order')),

                        Forms\Components\TextInput::make('discount_amount')
                            ->label(___('Discount Amount'))
                            ->numeric()
                            ->prefix('$')
                            ->step(0.01)
                            ->helperText(___('Discount amount applied to this order')),

                        Forms\Components\Textarea::make('notes')
                            ->label(___('Notes'))
                            ->maxLength(1000)
                            ->rows(3)
                            ->columnSpanFull()
                            ->helperText(___('Additional notes or special instructions')),
                    ])->columns(3),
            ]);
    }
}
