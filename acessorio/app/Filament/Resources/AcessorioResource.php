<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcessorioResource\Pages;
use App\Filament\Resources\AcessorioResource\RelationManagers;
use App\Models\Acessorio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AcessorioResource extends Resource
{
    protected static ?string $model = Acessorio::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                
                TextInput::make('nome')
                    ->label('Nome')
                    ->required(),

                TextInput::make('fabricante')
                    ->label('Fabricante')
                    ->required(),

                TextInput::make('preco')
                    ->label('Preço')
                    ->numeric()
                    ->required(),

                TextInput::make('quantidade')
                    ->label('Quantidade')
                    ->numeric()
                    ->required(),

                TextInput::make('estoque_minimo')
                    ->label('Estoque Mínimo')
                    ->numeric()
                    ->required(),
                
                TextInput::make('compatibilidade')
                    ->label('Compatibilidade (Modelo do Smartphone, PC, etc.)')
                    ->required(),

                
                TextInput::make('material')
                    ->label('Material do Acessório')
                    ->required(),

                TextInput::make('cor')
                    ->label('Cor')
                    ->required(),
                
                TextInput::make('garantia')
                    ->label('Garantia do Acessório')
                    ->numeric()
                    ->required(),

                

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('nome')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('fabricante')
                    ->label('Fabricante')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('preco')
                    ->label('Preço em R$')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('quantidade')
                    ->label('Quantidade')
                    ->sortable(),

                TextColumn::make('estoque_minimo')
                    ->label('Estoque Mínimo')
                    ->sortable(),

                TextColumn::make('compatibilidade')
                    ->label('Compatibilidade')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('material')
                    ->label('Material')
                    ->sortable(),

                TextColumn::make('cor')
                    ->label('Cor')
                    ->sortable(),

                TextColumn::make('garantia')
                    ->label('Garantia')
                    ->sortable(),
                
                

                
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()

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
            'index' => Pages\ListAcessorios::route('/'),
            'create' => Pages\CreateAcessorio::route('/create'),
            'edit' => Pages\EditAcessorio::route('/{record}/edit'),
        ];
    }
}
