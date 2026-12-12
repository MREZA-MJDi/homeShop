<?php

namespace Database\Seeders\Concerns;

use Illuminate\Database\Eloquent\Model;

trait SeedsMissingRecords
{
    /** Add demo content only when the stable key does not already exist. */
    protected function createWhenMissing(Model $record, array $attributes): void
    {
        if ($record->exists) {
            return;
        }

        $record->fill($attributes);
        $record->save();
    }
}
