<?php

namespace App\Filament\Admin\Resources\Students\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Carbon\Carbon;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student_no')
                    ->label('Student ID')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name') // Column name in Filament table; does NOT need to exist in DB
                    ->label('Full Name') // The label shown in the table header
                    ->getStateUsing(fn($record) => trim(
                        $record->first_name . ' ' .
                            ($record->middle_name ? $record->middle_name . ' ' : '') .
                            $record->last_name
                    ))
                    ->sortable(), // Sorts based on the generated full name

                TextColumn::make('gender')
                    ->label('Gender')
                    ->sortable(),
                TextColumn::make('date_of_birth')
                    ->label('Age')
                    ->getStateUsing(fn($record) => Carbon::parse($record->date_of_birth)->age)
                    ->sortable(),

                TextColumn::make('admission_date')
                    ->label('Admission Date')
                    ->date('d-M-y')  // short format
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->sortable(),

                TextColumn::make('remarks')
                    ->label('Remarks')
                    ->limit(50)
                    ->wrap(),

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
            ]);
    }
}
