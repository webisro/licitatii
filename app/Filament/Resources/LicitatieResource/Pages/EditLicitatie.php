<?php

namespace App\Filament\Resources\LicitatieResource\Pages;

use App\Filament\Resources\LicitatieResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLicitatie extends EditRecord
{
    protected static string $resource = LicitatieResource::class;

    protected static ?string $title = 'Editează Licitația';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('Șterge'),
        ];
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
