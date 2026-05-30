<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LicitatieResource\Pages;
use App\Filament\Resources\LicitatieResource\RelationManagers;
use App\Models\Licitatie;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LicitatieResource extends Resource
{
    protected static ?string $model = Licitatie::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Licitații';
    protected static ?string $pluralModelLabel = 'Licitații';
    protected static ?string $modelLabel = 'Licitație';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detalii Licitație')
                    ->schema([
                        Forms\Components\DateTimePicker::make('datetime_gasire')
                            ->label('Data Găsirii'),
                        Forms\Components\TextInput::make('client')
                            ->label('Client')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'gasita' => 'Găsită',
                                'in_scriere' => 'În scriere',
                                'trimisa' => 'Trimisă',
                                'in_asteptare' => 'În așteptare',
                                'acceptata' => 'Acceptată',
                                'refuzata' => 'Refuzată',
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('observatii')
                            ->label('Observații')
                            ->columnSpanFull(),
                    ])->columns(3),

                Forms\Components\Section::make('Valori și Procente')
                    ->schema([
                        Forms\Components\TextInput::make('valoare_maxima')
                            ->label('Valoare Maximă')
                            ->numeric()
                            ->suffix('RON'),
                        Forms\Components\TextInput::make('valoare_estimata')
                            ->label('Valoare Estimată')
                            ->numeric()
                            ->suffix('RON'),
                        Forms\Components\TextInput::make('valoare_acceptata')
                            ->label('Valoare Acceptată')
                            ->numeric()
                            ->suffix('RON'),
                    ])->columns(3),

                Forms\Components\Section::make('Cronologie și Implementare')
                    ->schema([
                        Forms\Components\DateTimePicker::make('datetime_inceput_scriere')
                            ->label('Data Început Scriere'),
                        Forms\Components\DateTimePicker::make('datetime_trimitere')
                            ->label('Data Trimiterii'),
                        Forms\Components\TextInput::make('timp_necesar_implementare')
                            ->label('Timp Necesar Implementare'),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        $allColumns = [
            'datetime_gasire' => Tables\Columns\TextColumn::make('datetime_gasire')
                ->label('Data Găsirii')
                ->dateTime('d.m.Y H:i')
                ->sortable(),
            'client' => Tables\Columns\TextColumn::make('client')
                ->label('Client')
                ->searchable()
                ->sortable(),
            'valoare_estimata' => Tables\Columns\TextColumn::make('valoare_estimata')
                ->label('Val. Estimată')
                ->money('RON', locale: 'ro')
                ->sortable(),
            'valoare_maxima' => Tables\Columns\TextColumn::make('valoare_maxima')
                ->label('Val. Maximă')
                ->money('RON', locale: 'ro')
                ->sortable(),
            'valoare_acceptata' => Tables\Columns\TextColumn::make('valoare_acceptata')
                ->label('Val. Acceptată')
                ->money('RON', locale: 'ro')
                ->sortable(),
            'procent' => Tables\Columns\TextColumn::make('procent')
                ->label('% Est.')
                ->numeric(1)
                ->suffix('%')
                ->sortable(),
            'procent_acceptata' => Tables\Columns\TextColumn::make('procent_acceptata')
                ->label('% Acc.')
                ->numeric(1)
                ->suffix('%')
                ->sortable(),
            'status' => Tables\Columns\TextColumn::make('status')
                ->label('Status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'gasita' => 'gray',
                    'in_scriere' => 'warning',
                    'trimisa' => 'info',
                    'in_asteptare' => 'purple',
                    'acceptata' => 'success',
                    'refuzata' => 'danger',
                    default => 'gray',
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'gasita' => 'Găsită',
                    'in_scriere' => 'În scriere',
                    'trimisa' => 'Trimisă',
                    'in_asteptare' => 'În așteptare',
                    'acceptata' => 'Acceptată',
                    'refuzata' => 'Refuzată',
                    default => $state,
                })
                ->sortable(),
            'datetime_inceput_scriere' => Tables\Columns\TextColumn::make('datetime_inceput_scriere')
                ->label('Data Început Scriere')
                ->dateTime('d.m.Y H:i')
                ->sortable(),
            'datetime_trimitere' => Tables\Columns\TextColumn::make('datetime_trimitere')
                ->label('Data Trimitere')
                ->dateTime('d.m.Y H:i')
                ->sortable(),
            'timp_necesar_implementare' => Tables\Columns\TextColumn::make('timp_necesar_implementare')
                ->label('Timp Implementare')
                ->sortable(),
            'observatii' => Tables\Columns\TextColumn::make('observatii')
                ->label('Observații')
                ->limit(50),
        ];

        // Mandatory columns always at the start
        $columns = [
            $allColumns['client'],
            $allColumns['valoare_estimata'],
        ];

        $sessionOrder = session('licitatii_column_order');
        if ($sessionOrder && is_array($sessionOrder)) {
            foreach ($sessionOrder as $item) {
                $columnName = is_array($item) ? ($item['name'] ?? null) : $item;
                if ($columnName && isset($allColumns[$columnName]) && !in_array($columnName, ['client', 'valoare_estimata'])) {
                    $columns[] = $allColumns[$columnName];
                }
            }
        } else {
            // Default columns if no session
            foreach (static::getDefaultColumnOrder() as $columnName) {
                if (isset($allColumns[$columnName]) && !in_array($columnName, ['client', 'valoare_estimata'])) {
                    $columns[] = $allColumns[$columnName];
                }
            }
        }

        return $table
            ->columns($columns)
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'gasita' => 'Găsită',
                        'in_scriere' => 'În scriere',
                        'trimisa' => 'Trimisă',
                        'in_asteptare' => 'În așteptare',
                        'acceptata' => 'Acceptată',
                        'refuzata' => 'Refuzată',
                    ]),
                Tables\Filters\Filter::make('datetime_gasire')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('De la'),
                        Forms\Components\DatePicker::make('to')->label('Până la'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('datetime_gasire', '>=', $date),
                            )
                            ->when(
                                $data['to'],
                                fn (Builder $query, $date): Builder => $query->whereDate('datetime_gasire', '<=', $date),
                            );
                    })
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Editează'),
                Tables\Actions\DeleteAction::make()
                    ->label('Șterge'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Șterge selectate'),
                ])->label('Acțiuni în masă'),
            ])
            ->emptyStateHeading('Nu există licitații înregistrate')
            ->emptyStateDescription('Începe prin a crea prima licitație folosind butonul de mai sus.')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Adaugă Licitație'),
            ]);
    }

    public static function getToggleableColumnOptions(): array
    {
        return [
            'datetime_gasire' => 'Data Găsirii',
            'valoare_maxima' => 'Val. Maximă',
            'valoare_acceptata' => 'Val. Acceptată',
            'procent' => '% Est.',
            'procent_acceptata' => '% Acc.',
            'status' => 'Status',
            'datetime_inceput_scriere' => 'Data Început Scriere',
            'datetime_trimitere' => 'Data Trimitere',
            'timp_necesar_implementare' => 'Timp Implementare',
            'observatii' => 'Observații',
        ];
    }

    public static function getDefaultColumnOrder(): array
    {
        return [
            'datetime_gasire',
            'status',
            'valoare_acceptata',
            'procent',
        ];
    }

    public static function getDefaultColumnOrderWithLabels(): array
    {
        $options = static::getToggleableColumnOptions();
        $order = [];
        
        foreach (static::getDefaultColumnOrder() as $name) {
            if (isset($options[$name])) {
                $order[] = ['name' => $name, 'label' => $options[$name]];
            }
        }
        
        return $order;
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
            'index' => Pages\ListLicitaties::route('/'),
            'create' => Pages\CreateLicitatie::route('/create'),
            'edit' => Pages\EditLicitatie::route('/{record}/edit'),
        ];
    }
}
