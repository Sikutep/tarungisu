<?php

namespace App\Filament\Resources\Markets\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MarketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('category')
                    ->default(null),
                FileUpload::make('image_url')
                    ->image(),
                Select::make('status')
                    ->options(['open' => 'Open', 'closed' => 'Closed', 'resolved' => 'Resolved'])
                    ->default('open')
                    ->required(),
                Select::make('resolution')
                    ->options(['yes' => 'Yes', 'no' => 'No'])
                    ->default(null),
                DateTimePicker::make('end_date')
                    ->required(),
                TextInput::make('pool_yes')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('pool_no')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
