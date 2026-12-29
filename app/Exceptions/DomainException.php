<?php

namespace App\Exceptions;

/** Pelanggaran aturan bisnis RAWAT (mis. jadwal bentrok = 409). */
class DomainException extends \RuntimeException
{
    public function __construct(string $message, public int $status = 409)
    {
        parent::__construct($message);
    }
}
