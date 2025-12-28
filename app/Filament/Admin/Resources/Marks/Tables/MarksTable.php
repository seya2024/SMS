<?php

namespace App\Filament\Admin\Resources\Marks\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class MarksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('student.first_name')
                    ->label('Student')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('subject.name')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('exam.name')
                    ->label('Exam')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('score')
                    ->label('Score')
                    ->sortable(),

                TextColumn::make('grade_letter')
                    ->label('Grade')
                    ->sortable(),

                TextColumn::make('remark')
                    ->label('Remark')
                    ->sortable()
                    ->limit(50)
                    ->wrap(),

                TextColumn::make('submitted_by.first_name')
                    ->label('Submitted By')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('submitted_at')
                    ->label('Submitted At')
                    ->sortable(),

                TextColumn::make('is_locked')
                    ->label('Locked')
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
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
