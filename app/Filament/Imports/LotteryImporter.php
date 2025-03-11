<?php

namespace App\Filament\Imports;

use App\Models\Lottery;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class LotteryImporter extends Importer
{
    protected static ?string $model = Lottery::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('lottery_number')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer']),
            ImportColumn::make('full_name')
                ->rules(['max:255']),
            ImportColumn::make('department')
                ->rules(['max:255']),
        ];
    }

    public function resolveRecord(): ?Lottery
    {
        // return Lottery::firstOrNew([
        //     // Update existing records, matching them by `$this->data['column_name']`
        //     'email' => $this->data['email'],
        // ]);

        return new Lottery();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your lottery import has completed and ' . number_format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
