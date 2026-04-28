<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<style>
    body {
        width: 100%;
    }
    .student-main-container {
     width: 100%;
     height: 100%;
    }
    
.table-wrapper {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}


th {
    font-size: 7px;
    border: 1px solid #000;
    padding: 500px;
    height: 20px;
}

td {
    font-size: 6px;
    border: 1px solid #2e2d2d;
    padding: 10px;
    padding: 20px 0;
    height: 15px;"
}
</style>
<div class="student-main-container">
    <table class="table-wrapper">
        <tbody>
            <!-- Header row manually rendered as first row -->
            <tr>
                <td style="font-weight:bold; width: 100px;">Department</td>
                <td style="font-weight:bold; width: 40px;">Major</td>
                <td style="font-weight:bold; width: 60px;">Curriculum</td>
                <td style="font-weight:bold; width: 40px;">School ID</td>
                <td style="font-weight:bold; width: 50px;">Year Level</td>
                <td style="font-weight:bold; width: 70px;">Last Name</td>
                <td style="font-weight:bold; width: 70px;">First Name</td>
                <td style="font-weight:bold; width: 70px;">Middle Name</td>
                <td style="font-weight:bold; width: 50px;">Gender</td>
                <td style="font-weight:bold; width: 40px;">Nationality</td>
                <td style="font-weight:bold; width: 40px;">Course No</td>
                <td style="font-weight:bold; width: 60px;">Descriptive Title</td>
                <td style="font-weight:bold; width: 50px;">Units</td>
                <td style="font-weight:bold; width: 50px;">Final</td>
                <td style="font-weight:bold; width: 40px;">Remark</td>
            </tr>

            <!-- All data rows -->
            @foreach($allRows as $row)
                <tr>
                    <td>{{ $row['department'] }}</td>
                    <td>{{ $row['major'] }}</td>
                    <td>{{ $row['curriculum'] }}</td>
                    <td>{{ $row['schoolID'] }}</td>
                    <td>{{ $row['yearLevel'] }}</td>
                    <td>{{ $row['lname'] }}</td>
                    <td>{{ $row['fname'] }}</td>
                    <td>{{ $row['mname'] }}</td>
                    <td>{{ $row['gender'] }}</td>
                    <td>{{ $row['nationality'] }}</td>
                    <td>{{ $row['course_no'] }}</td>
                    <td>{{ $row['descriptive_title'] }}</td>
                    <td style="text-align:center;">{{ $row['units'] }}</td>
                    <td style="text-align:center;">{{ $row['final'] }}</td>
                    <td>{{ $row['remark'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>