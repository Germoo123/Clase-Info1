<?php

namespace App\Filament\Resources\Productos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;


class ProductoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('Producto')
                    ->required(),
                TextInput::make('Marca')
                    ->required(),
                FileUpload::make('Modelo')

                    ->required(),
                TextInput::make('Talla')
                    ->required(),
                TextInput::make('Precio')
                    ->required(),
            ]);
    }
}
