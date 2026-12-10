<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class CsvImportReader
{
    public function read(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'rb');

        if ($handle === false) {
            throw new \RuntimeException('No se pudo leer el archivo CSV recibido.');
        }

        try {
            $firstLine = fgets($handle);
            if ($firstLine === false) {
                throw ValidationException::withMessages(['archivo' => 'El archivo CSV está vacío.']);
            }

            $delimiter = $this->detectDelimiter($firstLine);
            rewind($handle);
            $headers = fgetcsv($handle, null, $delimiter, '"', '');

            if ($headers === false) {
                throw ValidationException::withMessages(['archivo' => 'No se pudo leer la cabecera del CSV.']);
            }

            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
            $headers = array_map(fn ($header) => strtolower(trim((string) $header)), $headers);

            if ($headers === [] || count($headers) !== count(array_unique($headers))) {
                throw ValidationException::withMessages(['archivo' => 'La cabecera del CSV está vacía o contiene columnas repetidas.']);
            }

            $rows = [];
            $lineNumber = 1;

            while (($values = fgetcsv($handle, null, $delimiter, '"', '')) !== false) {
                $lineNumber++;

                if (count($values) === 1 && trim((string) $values[0]) === '') {
                    continue;
                }

                if (count($rows) >= 5000) {
                    throw ValidationException::withMessages([
                        'archivo' => 'El archivo no puede superar 5.000 filas por importación.',
                    ]);
                }

                if (count($values) !== count($headers)) {
                    throw ValidationException::withMessages([
                        'archivo' => "La fila {$lineNumber} tiene un número de columnas incorrecto.",
                    ]);
                }

                $rows[] = [
                    'line' => $lineNumber,
                    'values' => array_combine($headers, $values),
                ];
            }

            if ($rows === []) {
                throw ValidationException::withMessages(['archivo' => 'El CSV no contiene filas para importar.']);
            }

            return ['headers' => $headers, 'rows' => $rows];
        } finally {
            fclose($handle);
        }
    }

    private function detectDelimiter(string $line): string
    {
        $delimiters = [
            ';' => substr_count($line, ';'),
            ',' => substr_count($line, ','),
            "\t" => substr_count($line, "\t"),
        ];
        arsort($delimiters);

        return (string) array_key_first($delimiters);
    }
}
