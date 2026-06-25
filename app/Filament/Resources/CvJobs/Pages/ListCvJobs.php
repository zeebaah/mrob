<?php

namespace App\Filament\Resources\CvJobs\Pages;

use App\Filament\Resources\CvJobs\CvJobResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCvJobs extends ListRecords
{
    protected static string $resource = CvJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
