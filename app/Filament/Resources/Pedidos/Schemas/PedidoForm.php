<?php

namespace App\Filament\Resources\Pedidos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PedidoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('Pedido')
                    ->required(),
                TextInput::make('Cliente')
                    ->required(),
                TextInput::make('Fecha')
                    ->required(),
                TextInput::make('Total')
                    ->required(),
                TextInput::make('Estado')
                    ->required(),
            ]);
    }
}
