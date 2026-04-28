<?php

namespace App\Http\Controllers;

use App\Models\ClassArchive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Auth
use App\Models\ArchivedFinalGrade;
use App\Models\Classes;
use App\Models\User;
use App\Models\RawGrade;
use TCPDF;


class CustomPDF extends TCPDF
{
    public function Header()
    {
        // Leave empty to remove the default header (including the black line)
    }
}


class ClassArchiveController extends Controller
{
    public function index(Request $request)
{
    $termOrder = ['Prelim', 'Midterm', 'Semi-Finals', 'Finals'];

    $loggedInUser = Auth::user();
    $loggedInInstructor = $loggedInUser->name;
    $roles = explode(',', $loggedInUser->role);

    $isAdmin = in_array('admin', $roles);

    $query = ClassArchive::query();

    if (!$isAdmin) {
        $query->where('instructor', $loggedInInstructor);
    }

    if ($request->filled('academic_year')) {
        $query->where('academic_year', $request->academic_year);
    }

    if ($request->filled('course_no')) {
        $query->where('course_no', 'LIKE', '%' . $request->course_no . '%');
    }

    $records = $query->orderBy('academic_year', 'desc')
        ->orderBy('academic_period')
        ->orderBy('descriptive_title')
        ->orderBy('course_no')
        ->get();

    $uniqueInstructors = ClassArchive::selectRaw('DISTINCT TRIM(LOWER(instructor)) as instructor')
        ->orderBy('instructor')
        ->pluck('instructor')
        ->map(fn($name) => ucwords($name))
        ->unique()
        ->values();

    // ✅ Group by classID and preserve program
    $archivedData = $records->groupBy('academic_year')
        ->map(function ($yearGroup) use ($termOrder) {
            return $yearGroup->groupBy('academic_period')
                ->map(function ($periodGroup) use ($termOrder) {
                    return $periodGroup->groupBy('classID')
                        ->map(function ($classGroup) use ($termOrder) {
                            return $classGroup->groupBy('instructor')
                                ->map(function ($instructorGroup) use ($termOrder) {
                                    return $instructorGroup->groupBy('descriptive_title')
                                        ->map(function ($titleGroup) use ($termOrder) {
                                            return $titleGroup->groupBy('periodic_term')
                                                ->sortBy(fn($_, $key) => array_search($key, $termOrder));
                                        });
                                });
                        });
                });
        });

    // ✅ Include program in finalGrades
    $finalGrades = ArchivedFinalGrade::all()->groupBy(function ($item) {
        return $item->academic_year . '|' . $item->academic_period . '|' . $item->classID . '|' . $item->instructor . '|' . $item->descriptive_title . '|' . $item->studentID;
    });

    return view('instructor.my_class_archive', compact('archivedData', 'uniqueInstructors', 'finalGrades'));
}








    public function generateGradeSheetPDF(Request $request)
{
  $academic_year     = $request->academic_year;
$academic_period   = $request->academic_period;
$course_no         = $request->course_no;
$instructor        = $request->instructor;
$descriptive_title = $request->descriptive_title;
$classID           = $request->classID;

// ✅ DEFINE ONCE (FIX)
$isSummer = strtolower(trim($academic_period)) === 'summer';

    // ================= FETCH FINAL GRADES =================
    $finalGrades = \App\Models\ArchivedFinalGrade::where([
        ['academic_year', $academic_year],
        ['academic_period', $academic_period],
        ['classID', $classID],
        ['course_no', $course_no],
        ['instructor', $instructor],
        ['descriptive_title', $descriptive_title],
    ])
    ->orderBy('department')
    ->orderBy('abbreviation')
    ->orderBy('name')
    ->get();

    if ($finalGrades->isEmpty()) {
        return back()->with('error', 'No records found.');
    }

    // ================= GROUP BY DEPARTMENT + ABBREVIATION =================
    $gradesByGroup = $finalGrades->groupBy(function ($item) {
        return trim($item->department) . '|' . trim($item->abbreviation);
    });

    // ================= MAPPINGS =================
    $programHeads = [
        'Computer Science'            => 'Marjon D. Senarlo, MSIT',
        'Business Administration'     => 'Arlene N. Bacus, MBA',
        'Education'                   => 'Everose C. Toylo, M.Ed.',
        'Criminology'                 => 'Jennilyn B. Obena, MSCrim',
        'English Language Studies'    => 'Anacleto S. Dolar Jr., MATE',
        'Social Work'                 => 'Sherlita A. Sintos, RSW',
    ];

    $deptLogos = [
        'COLLEGE OF COMPUTER SCIENCE'          => public_path('system_images/comsci.jpg'),
        'COLLEGE OF BUSINESS ADMINISTRATION'   => public_path('system_images/cba.jpg'),
        'COLLEGE OF EDUCATION'                 => public_path('system_images/educ.jpg'),
        'COLLEGE OF CRIMINOLOGY'               => public_path('system_images/crim.jpg'),
        'COLLEGE OF ENGLISH LANGUAGE STUDIES'  => public_path('system_images/baels.jpg'),
        'COLLEGE OF SOCIAL WORK'               => public_path('system_images/sw.jpg'),
    ];

    $schoolLogo = public_path('system_images/logo.jpg');

    // ================= CREATE PDF =================
    $pdf = new CustomPDF('P', 'mm', [215.9, 355.6], true, 'UTF-8', false);
    $pdf->SetCreator('CKCM Grading System');
    $pdf->SetAuthor($instructor);
    $pdf->SetTitle('Grading Sheet');
    $pdf->SetMargins(10, 10, 10, true);

    // ================= LOOP PER GROUP =================
    foreach ($gradesByGroup as $groupKey => $students) {

        [$department, $abbreviation] = explode('|', $groupKey);
        $schedule = $students->first()->schedule ?? '';

        // ================= FORCE COLLEGE BY DEPARTMENT =================
  // ================= FORCE COLLEGE BY ABBREVIATION =================
$educationAbbreviations = [
    'BEED',
    'BSED',
    'BSED - MATH',
    'BSED - ENGLISH',
    'BSED-MATH',
    'BSED-ENGLISH'
];

$bsbaAbbreviations = [
    'BSBA - FM',
    'BSBA -FM',
    'BSBA-OM',
    'BSBA - OM',
    'BSBA'
];

$bscsAbbreviations = [
    'BSCS',
    'BSCS - A',
    'BSCS - B',
    'BSCS-A',
    'BSCS-B'
];

$bscCrimAbbreviations = [
    'BS-CRIM',
    'BS - CRIM',
    'BSCRIM',
    'BSCRIM - A',
    'BSCRIM - B',
    'BSCRIM - C',
    'BS-crim',
    'BS-crim - A',
    'BS-crim - B',
    'BS-crim - C',
    'BSCRIM - LEA'
];

$bsswAbbreviations = [
    'BS-SW',
    'BSSW',
    'BSSW - A',
    'BSSW - B',
    'BSSW-A',
    'BSSW-B'
];

$bselsAbbreviations = [
    'BSELS',
    'BSELS - A',
    'BSELS - B',
    'BSEL-A',
    'BSEL-B'
];

$abbrUpper = strtoupper(trim($abbreviation));

if (in_array($abbrUpper, $educationAbbreviations)) {
    $college    = 'COLLEGE OF EDUCATION';
    $approvedBy = $programHeads['Education'];
    $deptLogo   = $deptLogos['COLLEGE OF EDUCATION'];

} elseif (in_array($abbrUpper, $bsbaAbbreviations)) {
    $college    = 'COLLEGE OF BUSINESS ADMINISTRATION';
    $approvedBy = $programHeads['Business Administration'];
    $deptLogo   = $deptLogos['COLLEGE OF BUSINESS ADMINISTRATION'];

} elseif (in_array($abbrUpper, $bscsAbbreviations)) {
    $college    = 'COLLEGE OF COMPUTER SCIENCE';
    $approvedBy = $programHeads['Computer Science'];
    $deptLogo   = $deptLogos['COLLEGE OF COMPUTER SCIENCE'];

} elseif (in_array($abbrUpper, $bscCrimAbbreviations)) {
    $college    = 'COLLEGE OF CRIMINOLOGY';
    $approvedBy = $programHeads['Criminology'];
    $deptLogo   = $deptLogos['COLLEGE OF CRIMINOLOGY'];

} elseif (in_array($abbrUpper, $bsswAbbreviations)) {
    $college    = 'COLLEGE OF SOCIAL WORK';
    $approvedBy = $programHeads['Social Work'];
    $deptLogo   = $deptLogos['COLLEGE OF SOCIAL WORK'];

} elseif (in_array($abbrUpper, $bselsAbbreviations)) {
    $college    = 'COLLEGE OF ENGLISH LANGUAGE STUDIES';
    $approvedBy = $programHeads['English Language Studies'];
    $deptLogo   = $deptLogos['COLLEGE OF ENGLISH LANGUAGE STUDIES'];

} elseif ($department === 'Education') {
    $college    = 'COLLEGE OF EDUCATION';
    $approvedBy = $programHeads['Education'];
    $deptLogo   = $deptLogos['COLLEGE OF EDUCATION'];

} elseif ($department === 'Business Administration') {
    $college    = 'COLLEGE OF BUSINESS ADMINISTRATION';
    $approvedBy = $programHeads['Business Administration'];
    $deptLogo   = $deptLogos['COLLEGE OF BUSINESS ADMINISTRATION'];

} else {
    $college    = 'COLLEGE OF ' . strtoupper($department);
    $approvedBy = $programHeads[$department] ?? '___________________________';
    $deptLogo   = $deptLogos[$college] ?? $schoolLogo;
}


    $pdf->AddPage();

    if ($isSummer) {
    // Name | Prelim | Final | Remarks = 100%
    $wName    = '55%';
    $wPrelim  = '15%';
    $wFinal   = '15%';
    $wRemarks = '15%';
} else {
    // Name | Prelim | Midterm | Semi | Final | Remarks = 100%
    $wName    = '40%';
    $wPrelim  = '10%';
    $wMid     = '10%';
    $wSemi    = '15%';
    $wFinal   = '10%';
    $wRemarks = '15%';
}
        $html = '
       <table width="100%">
        <tr>
            <td width="20%" align="right">
                <img src="' . $schoolLogo . '" width="70" >
            </td>
            <td width="60%" align="center">
                <p style="font-size:12px; font-weight:bold; line-height:2px;">CHRIST THE KING COLLEGE DE MARANDING, INC.</p>
                <p style="font-size:10px; line-height:1px;">Maranding Lala, Lanao del Norte</p>
                <p style="font-size:11px; font-weight:bold; line-height:15px;">' . $college . '</p>
                <p style="font-size:10px; font-weight:bold; line-height:10px;">GRADING SHEET</p>
                <p style=" line-height:1px;"></p>
            </td>
            <td width="20%" align="left">
                <img src="' . $deptLogo . '" width="70">
            </td>
        </tr>
         </table>
         <br>
        <table cellpadding="1" style=" margin-left:10px; font-size:10px;">
            <tr>
                <td><b>Instructor:</b> ' . $instructor . '</td>
                <td><b>Date:</b> ' . date('m/d/Y') . '</td>
            </tr>
            <tr>
                <td><b>Course Code:</b> '.$course_no.' ('.$abbreviation.')</td>
                <td><b>AY:</b> ' . $academic_year . '</td>
            </tr>
            <tr>
                <td><b>Descriptive Title:</b> ' . $descriptive_title . '</td>
                <td><b>Semester:</b> ' . $academic_period . '</td>
            </tr>
            <tr>
                <td><b>Number of Student:</b> ' . $students->count() . '</td>
                <td><b>Schedule:</b> ' . $schedule . '</td>
            </tr>
        </table>

        <table border="1" cellpadding="2" >
<thead>
<tr style="background-color:#eee; font-size:10px;">
    <th width="'.$wName.'" style="text-align:center;">Name of Student</th>
    <th width="'.$wPrelim.'" style="text-align:center;">Prelim</th>

    '.(!$isSummer ? '
        <th width="'.$wMid.'" style="text-align:center;">Midterm</th>
        <th width="'.$wSemi.'" style="text-align:center;">Semi-Final</th>
    ' : '').'

    <th width="'.$wFinal.'" style="text-align:center;">Final</th>
    <th width="'.$wRemarks.'" style="text-align:center;">Remarks</th>
</tr>
</thead>


            <tbody>
        ';
    foreach ($students as $student) {
    $html .= '
    <tr style="font-size:10px;">
        <td width="'.$wName.'" style="text-align:start;">'.htmlspecialchars($student->name).'</td>
        <td width="'.$wPrelim.'" style="text-align:center;">'.htmlspecialchars($student->prelim).'</td>';

    if (!$isSummer) {
        $html .= '
        <td width="'.$wMid.'" style="text-align:center;">'.htmlspecialchars($student->midterm).'</td>
        <td width="'.$wSemi.'" style="text-align:center;">'.htmlspecialchars($student->semi_finals).'</td>';
    }

    $html .= '
        <td width="'.$wFinal.'" style="text-align:center;">'.htmlspecialchars($student->final).'</td>
        <td width="'.$wRemarks.'" style="text-align:center;">'.htmlspecialchars($student->remarks).'</td>
    </tr>';
}

$colspan = $isSummer ? 4 : 6;
        $html .= '
            <tr>
                <td colspan="'.$colspan.'" style="text-align:center; font-weight:bold; border:none; font-size: 9px;">*******Nothing Follows********</td>
            </tr>
            </tbody></table><br>
        <br>
       <table>
            <tr>
                <td colspan="2" style="font-size:10px; text-align:left;">
                    Submitted by: <b style="font-size:9px;">' . strtoupper($instructor) . '</b><br>
                    <table width="100%"><tr><td align="center" style="font-size:9px;">Instructor</td><td></td></tr></table>
                </td>
            </tr>
            <tr>
              <td colspan="2" style="font-size:10px; text-align:center;"></td>
            </tr>
            <tr>

           <td style="font-size:10px; ">
                Approved by: <b style="font-size:9px;">' . strtoupper($approvedBy) . '</b><br>
                 <table width="100%"><tr><td align="center" style="font-size:9px;">Dean</td></tr></table>
            </td>
            <td style="font-size:10px; ">
                Submitted to:<b style="font-size:9px;"> ' . strtoupper('ELVYN P. SALMERON, MMEM') . '</b> <br>
                 <table width="100%"><tr><td align="center" style="font-size:9px;">Registrar</td></tr></table>
            </td>
        </tr>
        </table>
        <br>
        <p style="font-size:9px; line-height:10px; text-align:center;">
            1.0=<b>EXCELLENT</b> &nbsp; 1.25-1.5=<b>VERY SATISFACTORY</b> &nbsp; 1.75-2.0=<b>SATISFACTORY</b>
            2.25-2.5=<b>FAIR</b> &nbsp; 2.75-3.0=<b>POOR</b> &nbsp; 5.0=<b>FAILED</b>
        </p>
        <div style="height: 10px;"></div>
        <p style="line-height:0; font-size:9px; ">*Attachment: Summary of Students with Deficiency</p>
        <p style="line-height:0; font-size:9px; ">*Copy Furnished: Instructor, College Dean and Registrar</p>
        ';

        $pdf->writeHTML($html, true, false, true, false, '');
    }

    $pdf->Output('gradesheet.pdf', 'I');
    exit;
}


public function academicGradesArchive()
{
    // Fetch all archived grades with student relationship
    $archivedGrades = ArchivedFinalGrade::with('student')->get();

    // Group by academic year -> academic period -> department
    $archivedData = $archivedGrades
        ->groupBy('academic_year')
        ->map(function ($yearGroup) {
            return $yearGroup->groupBy('academic_period')
                ->map(function ($periodGroup) {
                    return $periodGroup->groupBy('department');
                });
        });

    return view('registrar.academic_grades_archive', compact('archivedData'));
}


public function generateAcademicGradesPDF(Request $request)
{
    // ✅ GET FILTER VALUES
    $academicYear   = $request->academic_year;
    $academicPeriod = $request->academic_period;
    $department     = $request->department;

    // ✅ FILTERED QUERY
    $archivedGrades = ArchivedFinalGrade::with('student')
        ->where('academic_year', $academicYear)
        ->where('academic_period', $academicPeriod)
        ->where('department', $department)
        ->get();

    // ✅ GROUP FILTERED DATA
    $archivedData = $archivedGrades
        ->groupBy('academic_year')
        ->map(function ($yearGroup) {
            return $yearGroup->groupBy('academic_period')
                ->map(function ($periodGroup) {
                    return $periodGroup->groupBy('department');
                });
        });

    // ================= PDF SETTINGS =================
    $pdf = new CustomPDF('L', 'mm', [330.2, 215.9], true, 'UTF-8', false);
    $pdf->SetMargins(15, 15, 15);
    $pdf->SetAutoPageBreak(true, 15);

    // ================= COVER PAGE =================
    $pdf->AddPage();

    $departmentLogos = [
        'Bachelor of Science in Computer Science'        => 'comsci.jpg',
        'Bachelor of Arts in English Language Studies'  => 'baels.jpg',
        'Bachelor of Science in Social Work'            => 'sw.jpg',
        'Bachelor of Science in Business Administration'=> 'cba.jpg',
        'Bachelor of Science in Financial Management'=> 'cba.jpg',
        'Bachelor of Science in Operating Management'=> 'cba.jpg',
        'Bachelor of Science in Elementary Education'   => 'educ.jpg',
        'Bachelor of Elementary Education'              => 'educ.jpg',
        'Bachelor of Science in Education'              => 'educ.jpg',
        'Bachelor of Science in Secondary Education'    => 'educ.jpg',
        'Bachelor of Secondary Education'               => 'educ.jpg',
        'Bachelor of Science in Criminology'            => 'crim.jpg',
    ];

    $logoImage = $departmentLogos[$department] ?? 'default.png';

    // ================= COVER HTML =================
    $coverHtml = '
    <table width="100%" height="100%">
        <tr>
            <td width="25%"><img src="'.public_path('system_images/icon.png').'" height="120"></td>
            <td width="50%" align="center">
    ';

    foreach ($archivedData as $year => $periods) {
        $coverHtml .= "<h1 style='font-size: 48px;'>Academic Year: $year</h1>";
        foreach ($periods as $period => $departments) {
            $coverHtml .= "<h2>Academic Period: $period</h2>";
            foreach ($departments as $dept => $records) {
                $coverHtml .= "<h2>Department: $dept</h2>";
                break;
            }
            break;
        }
        break;
    }

    $coverHtml .= '
            </td>
            <td width="25%" align="right">
                <img src="'.public_path('system_images/'.$logoImage).'" height="120">
            </td>
        </tr>
    </table>';

    $pdf->writeHTML($coverHtml, true, false, true, false, '');

    // ================= TABLE PAGE =================
    $pdf->AddPage();

    // ✅ BUILD ROWS
    $allRows = [];

    foreach ($archivedData as $year => $periods) {
        foreach ($periods as $period => $departments) {
            foreach ($departments as $deptName => $records) {

                $groupedStudents = $records->groupBy('studentID');

                foreach ($groupedStudents as $studentID => $grades) {
                    $student   = $grades->first()->student;
                    $yearLevel = intval($grades->first()->academic_level ?? 0);
                    $lname     = $student->lname ?? '';

                    $firstRow = true;

                    foreach ($grades as $grade) {
                        $allRows[] = [
                            '_yearLevelSort' => $yearLevel,
                            '_lnameSort'     => $lname,

                            'department' => $firstRow ? $deptName : '',
                            'major' => $firstRow ? ($student->major ?? '') : '',
                            'curriculum' => $firstRow
                                ? (($student->abbreviation ?? '') . ' ' . ($student->batch_year ?? ''))
                                : '',
                            'schoolID' => $firstRow ? $studentID : '',
                            'yearLevel' => $firstRow ? $yearLevel : '',
                            'lname' => $firstRow ? $lname : '',
                            'fname' => $firstRow ? ($student->fname ?? '') : '',
                            'mname' => $firstRow ? ($student->mname ?? '') : '',
                            'gender' => $firstRow ? ($student->gender ?? '') : '',
                            'nationality' => $firstRow ? ($student->nationality ?? '') : '',
                            'course_no' => $grade->course_no,
                            'descriptive_title' => $grade->descriptive_title,
                            'units' => $grade->units,
                            'final' => $grade->final,
                            'remark' => $grade->final_remark,
                        ];

                        $firstRow = false;
                    }
                }
            }
        }
    }

    // ================= ✅ SORT HERE (IMPORTANT) =================
    usort($allRows, function ($a, $b) {

        // Year Level 1 → 2 → 3 → 4
        if ($a['_yearLevelSort'] !== $b['_yearLevelSort']) {
            return $a['_yearLevelSort'] <=> $b['_yearLevelSort'];
        }

        // Alphabetical by Last Name inside same year level
        return strcasecmp($a['_lnameSort'], $b['_lnameSort']);
    });

    // ================= RENDER AFTER SORT =================
    $tableHtml = view(
        'registrar.academic_grades_archive_pdf',
        compact('allRows')
    )->render();

    $pdf->writeHTML($tableHtml, true, false, true, false, '');
    $pdf->Output('Academic_Grades_Archive.pdf', 'I');
    exit;
}

public function studentGradesArchive()
{
    $archivedGrades = ArchivedFinalGrade::all();

    $students = $archivedGrades->groupBy('studentID')->map(function ($grades, $studentID) {
    $firstGrade = $grades->first();
    return [
        'studentID' => $firstGrade->studentID,
        'name' => $firstGrade->name,
        'gender' => $firstGrade->gender,
        'email' => $firstGrade->email,
        'department' => $firstGrade->department,
        'academic_level' => $firstGrade->academic_level, // ✅ ADDED
        'grades' => $grades->map(fn($grade) => [
            'instructor' => $grade->instructor,
            'course_no' => $grade->course_no,
            'descriptive_title' => $grade->descriptive_title,
            'units' => $grade->units,
            'final' => $grade->final,
            'remarks' => $grade->remarks,
        ])->toArray(),
    ];
})->values()->toArray();

    return view('registrar.student_grades_archive', compact('students'));
}


}