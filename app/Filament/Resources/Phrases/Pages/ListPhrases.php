<?php

namespace App\Filament\Resources\Phrases\Pages;

use App\Filament\Resources\Phrases\PhraseResource;
use App\Models\Phrase;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListPhrases extends ListRecords
{
    protected static string $resource = PhraseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    /**
     * @return array<string | int, Tab>
     */
    public function getTabs(): array
    {
        $totalCount = Phrase::query()->count();
        $stage1Count = Phrase::query()->where('stage', 1)->count();
        $stage2Count = Phrase::query()->where('stage', 2)->count();
        $stage3Count = Phrase::query()->where('stage', 3)->count();
        $sillyCount = Phrase::query()->where('is_sensible', false)->count();

        return [
            'todas' => Tab::make('Todas')
                ->badge($totalCount)
                ->badgeColor($totalCount > 0 ? 'success' : 'gray'),

            'etapa_1' => Tab::make('Etapa 1')
                ->badge($stage1Count)
                ->badgeColor($stage1Count > 0 ? 'info' : 'gray')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage', 1)),

            'etapa_2' => Tab::make('Etapa 2')
                ->badge($stage2Count)
                ->badgeColor($stage2Count > 0 ? 'warning' : 'gray')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage', 2)),

            'etapa_3' => Tab::make('Etapa 3')
                ->badge($stage3Count)
                ->badgeColor($stage3Count > 0 ? 'success' : 'gray')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage', 3)),

            'locas' => Tab::make('Locas')
                ->badge($sillyCount)
                ->badgeColor($sillyCount > 0 ? 'danger' : 'gray')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_sensible', false)),
        ];
    }
}
