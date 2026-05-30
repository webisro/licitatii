<?php

namespace App\Filament\Resources\LicitatieResource\Pages;

use App\Filament\Resources\LicitatieResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLicitatie extends CreateRecord
{
    protected static string $resource = LicitatieResource::class;
    
    protected static ?string $title = 'Adaugă Licitație';
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
