<?php

namespace App\Exceptions;

use RuntimeException;

class NeracaUnbalancedException extends RuntimeException
{
    public array $report;

    public function __construct(array $report, string $message = 'Aksi dibatalkan karena menyebabkan Neraca tidak seimbang antara Aktiva dan Pasiva.')
    {
        parent::__construct($message, 422);
        $this->report = $report;
    }

    public function getReport(): array
    {
        return $this->report;
    }
}
