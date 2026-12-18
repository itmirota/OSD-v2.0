<?php

namespace App\Services;

use App\Models\Employee;

class EmployeeNipService
{
    public function generateNextPlaintextNip(): string
    {
        // Jika kolom NIP bertipe angka atau digit teks, gunakan lockForUpdate() di dalam DB::transaction
        $lastNip = Employee::lockForUpdate()->max('nip');

        $nextNumber = $lastNip ? ((int) $lastNip + 1) : 1;

        return (string) $nextNumber;
    }
}
