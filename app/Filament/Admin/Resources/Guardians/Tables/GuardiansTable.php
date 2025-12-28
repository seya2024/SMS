<?php

namespace App\Filament\Admin\Resources\Guardians\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class GuardiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([


                TextColumn::make('first_name')
                    ->label('First Name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('last_name')
                    ->label('Last Name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('occupation')
                    ->label('Occupation')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('national_id')
                    ->label('National ID')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
