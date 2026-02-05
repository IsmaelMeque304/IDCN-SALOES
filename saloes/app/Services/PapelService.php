<?php

namespace App\Services;

use App\Models\Papel;

class PapelService
{
    /**
     * Garante que os papéis padrão existam.
     *
     * @param array<int, string> $papeis
     */
    public function ensureDefaultPapeis(array $papeis): void
    {
        foreach ($papeis as $papel) {
            Papel::firstOrCreate(['nome' => $papel]);
        }
    }
}
