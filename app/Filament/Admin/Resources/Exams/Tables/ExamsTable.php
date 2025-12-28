<?php

namespace App\Filament\Admin\Resources\Exams\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class ExamsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([


                TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('term')
                    ->label('Term')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('academic_year.name')
                    ->label('Academic Year')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('total_mark')
                    ->label('Total Mark')
                    ->sortable(),

                TextColumn::make('weight')
                    ->label('Weight')
                    ->sortable(),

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
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
