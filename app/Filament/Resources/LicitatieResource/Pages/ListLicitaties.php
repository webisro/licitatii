<?php

namespace App\Filament\Resources\LicitatieResource\Pages;

use App\Filament\Resources\LicitatieResource;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ListRecords;

class ListLicitaties extends ListRecords
{
    protected static string $resource = LicitatieResource::class;

    protected static ?string $title = 'Licitații';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('configure_columns')
                ->label('Configurare Tabel')
                ->icon('heroicon-m-cog-6-tooth')
                ->color('gray')
                ->modalHeading('Configurare Coloane Tabel')
                ->modalWidth('sm')
                ->form([
                    Forms\Components\Repeater::make('column_order')
                        ->label('Ordinea coloanelor active')
                        ->helperText('Trage pentru reordonare. Coloanele Client și Val. Estimată sunt fixe.')
                        ->schema([
                            Forms\Components\ViewField::make('name')
                                ->view('filament.forms.components.compact-column-item')
                        ])
                        ->reorderableWithDragAndDrop()
                        ->deletable(true)
                        ->addable(false)
                        ->extraAttributes(['class' => 'compact-column-repeater']),
                    
                    Forms\Components\Select::make('add_column')
                        ->label('Activează coloană nouă')
                        ->placeholder('Alege o coloană...')
                        ->options(function (Forms\Get $get) {
                            $all = LicitatieResource::getToggleableColumnOptions();
                            $current = collect($get('column_order'))->pluck('name')->toArray();
                            return array_diff_key($all, array_flip($current));
                        })
                        ->live()
                        ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                            if (!$state) return;
                            $items = $get('column_order') ?? [];
                            $items[] = ['name' => $state];
                            $set('column_order', $items);
                            $set('add_column', null);
                        })
                        ->searchable()
                ])
                ->fillForm(function () {
                    $order = session('licitatii_column_order');
                    if (!$order) {
                        $order = LicitatieResource::getDefaultColumnOrder();
                    }
                    
                    $items = [];
                    foreach ($order as $item) {
                        $name = is_array($item) ? ($item['name'] ?? null) : $item;
                        // Always exclude mandatory columns from the reorderable list
                        if ($name && !in_array($name, ['client', 'valoare_estimata'])) {
                            $items[] = ['name' => $name];
                        }
                    }
                    return ['column_order' => $items];
                })
                ->action(function (array $data) {
                    session()->put('licitatii_column_order', $data['column_order']);
                    session()->save();
                    return redirect(LicitatieResource::getUrl('index'));
                }),
            Actions\CreateAction::make()
                ->label('Adaugă Licitație'),
        ];
    }
}
