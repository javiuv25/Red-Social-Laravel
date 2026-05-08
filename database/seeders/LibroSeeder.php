<?php

namespace Database\Seeders;

use App\Models\Libro;
use Illuminate\Database\Seeder;

class LibroSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/libros.csv');

        if (! is_readable($path)) {
            return;
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);

            return;
        }

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 6) {
                continue;
            }

            Libro::create([
                'titulo' => $row[0],
                'autor' => $row[1],
                'editorial' => $row[2],
                'anio' => (int) $row[3],
                'isbn' => $row[4],
                'descripcion' => $row[5] !== '' ? $row[5] : null,
            ]);
        }

        fclose($handle);
    }
}
