<?php

namespace App\Filament\Resources\CvJobs;

use App\Filament\Resources\CvJobs\Pages\CreateCvJob;
use App\Filament\Resources\CvJobs\Pages\EditCvJob;
use App\Filament\Resources\CvJobs\Pages\ListCvJobs;
use App\Filament\Resources\CvJobs\Schemas\CvJobForm;
use App\Filament\Resources\CvJobs\Tables\CvJobsTable;
use App\Models\CvJob;
use App\Models\CvProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CvJobResource extends Resource
{
    protected static ?string $model = CvJob::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $navigationLabel = 'Erhvervserfaring';

    protected static ?string $modelLabel = 'job';

    protected static ?string $pluralModelLabel = 'jobs';

    protected static ?string $navigationParentItem = 'CV';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return CvJobForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CvJobsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('cv_profile_id', CvProfile::current()->id);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCvJobs::route('/'),
            'create' => CreateCvJob::route('/create'),
            'edit' => EditCvJob::route('/{record}/edit'),
        ];
    }
}
