<?php

namespace App\Domain\Reports;

use Carbon\Carbon;
use Illuminate\Support\Collection;

/** ABSTRACTION: the report page works with any generator, whatever data it builds. */
interface ReportGeneratorInterface
{
    public function title(): string;

    /** @return list<string> */
    public function columns(): array;

    /** @return Collection<int, list<string|int|float>> rows aligned with columns() */
    public function rows(?Carbon $from, ?Carbon $to): Collection;
}
