<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\StudentsExport;
use Maatwebsite\Excel\Facades\Excel;
use Faker\Factory as Faker;

class StudentExportController extends Controller
{
    public function downloadMockupExcel(Request $request)
    {
        $faker = Faker::create();

        // ចំនួន rows (default = 100)
        $count = (int) $request->get('rows', 100);

        $programs = ['Computer Science', 'Software Engineering', 'Business', 'Economics', 'Civil Engineering'];
        $statuses = ['Active', 'Graduated', 'On Leave', 'Dropped'];

        $rows = [];

        for ($i = 1; $i <= $count; $i++) {
            $gender = $faker->randomElement(['Male', 'Female']);
            $firstName = $faker->firstName($gender === 'Male' ? 'male' : 'female');
            $lastName = $faker->lastName;
            $dob = $faker->date('Y-m-d', '-18 years');
            $email = strtolower($firstName . '.' . $lastName . $faker->numberBetween(1, 999) . '@example.com');
            $phone = $faker->e164PhoneNumber;
            $program = $faker->randomElement($programs);
            $year = $faker->numberBetween(1, 5);
            $status = $faker->randomElement($statuses);

            $rows[] = [
                $i,
                $firstName,
                $lastName,
                $gender,
                $dob,
                $email,
                $phone,
                $program,
                $year,
                $status,
            ];
        }

        $fileName = "students_mockup_{$count}.xlsx";

        // ទាញ File Excel ចុះផ្ទាល់
        return Excel::download(new StudentsExport($rows), $fileName);
    }
}
