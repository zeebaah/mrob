<?php

namespace App\Filament\Resources\CvJobs\Pages;

use App\Filament\Resources\CvJobs\CvJobResource;
use App\Models\CvProfile;
use Filament\Resources\Pages\CreateRecord;

class CreateCvJob extends CreateRecord
{
    protected static string $resource = CvJobResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['cv_profile_id'] = CvProfile::current()->id;

        return $data;
    }
}
