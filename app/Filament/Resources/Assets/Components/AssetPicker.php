<?php

namespace App\Filament\Resources\Assets\Components;

use App\Enums\AssetKind;
use App\Filament\Resources\Assets\Schemas\AssetForm;
use App\Models\Asset;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;

/**
 * A searchable select for choosing an existing asset of one kind, with an
 * inline form for uploading a new one without leaving the page.
 */
class AssetPicker
{
    public static function make(string $field, string $relationship, AssetKind $kind): Select
    {
        return Select::make($field)
            ->relationship(
                $relationship,
                'original_name',
                fn (Builder $query): Builder => (match ($kind) {
                    AssetKind::Image => $query->images(),
                    AssetKind::Video => $query->videos(),
                    AssetKind::Document => $query->documents(),
                })->latest(),
            )
            ->getOptionLabelFromRecordUsing(fn (Asset $record): string => self::label($record, $kind))
            ->allowHtml()
            ->searchable(['original_name', 'path', 'alt'])
            ->preload()
            ->createOptionForm(AssetForm::components([$kind]))
            ->createOptionModalHeading("Upload a new {$kind->getLabel()}");
    }

    private static function label(Asset $asset, AssetKind $kind): string
    {
        $name = e($asset->original_name ?? $asset->path ?? $asset->external_url);

        if ($kind !== AssetKind::Image || ! $asset->url) {
            return $name;
        }

        $url = e($asset->url);

        return "<span style=\"display:flex;align-items:center;gap:.6rem\"><img src=\"{$url}\" alt=\"\" style=\"height:2.25rem;width:3rem;object-fit:cover;border-radius:.25rem\"> {$name}</span>";
    }
}
