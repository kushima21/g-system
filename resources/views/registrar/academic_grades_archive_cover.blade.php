@vite(['resources/css/cover.css', 'resources/js/app.js'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Grades Archive Cover</title>
</head>
<body>
    <table width="100%" height="100%">
        <tr>
            <td width="25%">
                <img src="{{ public_path('system_images/icon.png') }}" height="120">
            </td>

            <td width="50%" align="center"  valign="middle">

                @foreach ($archivedData as $academicYear => $periods)
                    <h1 style="font-size:53;">Academic Year: {{ $academicYear }}</h1>

                    @foreach ($periods as $academicPeriod => $departments)
                        <h2 style="font-size:26px;">Academic Period: {{ $academicPeriod }}</h2>

                        @foreach ($departments as $department => $records)
                            <h2 style="font-size:26px;">Department: {{ $department }}</h2>
                            @break
                        @endforeach
                        @break
                    @endforeach
                    @break
                @endforeach

            </td>

            <td width="25%" align="right">
                <img src="{{ public_path('system_images/comsci.jpg') }}" height="120">
            </td>
        </tr>
    </table>
</body>
</html>
