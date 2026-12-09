<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FollowUpResource\Pages;
use App\Models\FollowUp;
use App\Models\Resident;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;

class FollowUpResource extends Resource
{
    protected static ?string $model = FollowUp::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Health Monitoring';

    protected static ?string $navigationLabel = 'Follow-ups';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Resident Information')
                ->schema([
                    Forms\Components\Select::make('resident_id')
                        ->label('Resident')
                        ->relationship('resident', 'first_name')
                        ->getOptionLabelFromRecordUsing(
                            fn (Resident $record) =>
                                "{$record->first_name} {$record->last_name}"
                        )
                        ->searchable(['first_name', 'last_name'])
                        ->preload()
                        ->required(),
                ]),

            Forms\Components\Section::make('Follow-up Details')
                ->schema([
                    Forms\Components\DatePicker::make('follow_up_date')
                        ->required(),

                    Forms\Components\TextInput::make('purpose')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('status')
                        ->options([
                            'Pending' => 'Pending',
                            'Completed' => 'Completed',
                            'Missed' => 'Missed',
                        ])
                        ->required(),

                    Forms\Components\DatePicker::make('completed_date')
                        ->visible(fn (Forms\Get $get) =>
                            $get('status') === 'Completed'
                        ),

                    Forms\Components\Textarea::make('instructions')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('remarks')
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('Resident Information')
                ->schema([
                    TextEntry::make('resident.first_name')
                        ->label('First Name'),

                    TextEntry::make('resident.last_name')
                        ->label('Last Name'),
                ])
                ->columns(2),

            Section::make('Follow-up Details')
                ->schema([
                    TextEntry::make('follow_up_date')->date(),

                    TextEntry::make('purpose'),

                    TextEntry::make('status')->badge(),

                    TextEntry::make('completed_date')
                        ->date()
                        ->placeholder('Not completed'),

                    TextEntry::make('instructions')
                        ->placeholder('No instructions'),

                    TextEntry::make('remarks')
                        ->placeholder('No remarks'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('resident.first_name')
                    ->label('First Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('resident.last_name')
                    ->label('Last Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('follow_up_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('purpose')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Completed' => 'success',
                        'Missed' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Completed' => 'Completed',
                        'Missed' => 'Missed',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalHeading('Follow-up Details')
                    ->modalWidth('4xl'),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFollowUps::route('/'),
            'create' => Pages\CreateFollowUp::route('/create'),
            'edit' => Pages\EditFollowUp::route('/{record}/edit'),
        ];
    }
}
