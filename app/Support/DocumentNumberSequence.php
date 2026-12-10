<?php

namespace App\Support;

use App\Models\Albaran;
use App\Models\AppSetting;
use App\Models\Factura;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DocumentNumberSequence
{
    private const DOCUMENTS = [
        'factura' => [
            'key' => 'next_invoice_number',
            'prefix' => 'FAC',
            'model' => Factura::class,
        ],
        'albaran' => [
            'key' => 'next_albaran_number',
            'prefix' => 'ALB',
            'model' => Albaran::class,
        ],
    ];

    public function currentValues(): array
    {
        return [
            'factura' => $this->currentValue('factura'),
            'albaran' => $this->currentValue('albaran'),
        ];
    }

    public function updateNextNumbers(int $factura, int $albaran): void
    {
        DB::transaction(function () use ($factura, $albaran): void {
            foreach (['factura' => $factura, 'albaran' => $albaran] as $document => $number) {
                $setting = AppSetting::where('key', self::DOCUMENTS[$document]['key'])
                    ->lockForUpdate()
                    ->firstOrFail();
                $minimum = $this->highestExistingNumber($document) + 1;

                if ($number < $minimum) {
                    throw ValidationException::withMessages([
                        $document => 'El siguiente número debe ser '.$minimum.' o superior para no repetir documentos existentes.',
                    ]);
                }

                $setting->value = $number;
                $setting->save();
            }
        });
    }

    public function nextInvoiceNumber(): string
    {
        return $this->reserve('factura');
    }

    public function nextAlbaranNumber(): string
    {
        return $this->reserve('albaran');
    }

    private function reserve(string $document): string
    {
        $definition = self::DOCUMENTS[$document];
        $setting = AppSetting::where('key', $definition['key'])
            ->lockForUpdate()
            ->firstOrFail();
        $number = max($setting->value, $this->highestExistingNumber($document) + 1);

        $setting->value = $number + 1;
        $setting->save();

        return $definition['prefix'].str_pad((string) $number, 6, '0', STR_PAD_LEFT);
    }

    private function currentValue(string $document): int
    {
        $definition = self::DOCUMENTS[$document];
        $configured = AppSetting::where('key', $definition['key'])->value('value');

        return max((int) $configured, $this->highestExistingNumber($document) + 1);
    }

    private function highestExistingNumber(string $document): int
    {
        $definition = self::DOCUMENTS[$document];
        $model = $definition['model'];
        $prefix = $definition['prefix'];
        $highest = 0;

        foreach ($model::withTrashed()->where('numero', 'like', $prefix.'%')->pluck('numero') as $value) {
            if (preg_match('/^'.$prefix.'(\d+)$/', $value, $matches)) {
                $highest = max($highest, (int) $matches[1]);
            }
        }

        return $highest;
    }
}
