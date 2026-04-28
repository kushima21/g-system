<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

class StudentsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        DB::beginTransaction();

        try {
            foreach ($rows as $row) {

                // ✅ skip empty rows
                if (
                    empty($row['studentid']) ||
                    empty($row['fname']) ||
                    empty($row['lname']) ||
                    empty($row['department']) ||
                    empty($row['email'])
                ) {
                    continue;
                }

                // ✅ skip duplicate studentID
                if (Student::where('studentID', $row['studentid'])->exists()) {
                    continue;
                }

                Student::create([
                    'fname'        => $row['fname'],
                    'mname'        => $row['mname'] ?? null,
                    'lname'        => $row['lname'],
                    'studentID'    => $row['studentid'],
                    'department'   => $row['department'],
                    'email'        => $row['email'],
                    'abbreviation' => $row['abbreviation'],
                    'gender'       => strtoupper($row['gender']),
                    'nationality'  => $row['nationality'],
                    'batch_year'   => $row['batch_year'],
                    'major'        => $row['major'] ?? null,
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
