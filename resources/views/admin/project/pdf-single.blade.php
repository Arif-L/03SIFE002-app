
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Detail Project</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 13px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            border: 1px solid #333;
            padding: 12px;
            vertical-align: middle;
        }

        td:first-child {
            width: 30%;
            font-weight: bold;
            background-color: #eeeeee;
        }

        img {
            width: 130px;
            height: 100px;
            object-fit: contain;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DETAIL PROJECT</h2>

    <table>
        <tr>
            <td>Logo</td>
            <td>
                @if($project->Logo && file_exists(public_path($project->Logo)))
                    <img class="w-auto h-auto mb-2 p-2 max-w-full max-h-full object-contain" src="{{ public_path($project->Logo) }}">
                @else
                    -
                @endif
            </td>
        </tr>

        <tr>
            <td>Customer</td>
            <td>{{ $project->Customer }}</td>
        </tr>

        <tr>
            <td>Project</td>
            <td>{{ $project->Project }}</td>
        </tr>

        <tr>
            <td>Product</td>
            <td>{{ $project->Product }}</td>
        </tr>

        <tr>
            <td>Lokasi</td>
            <td>{{ $project->Lokasi }}</td>
        </tr>

        <tr>
            <td>Tahun</td>
            <td>{{ $project->Tahun }}</td>
        </tr>
    </table>

</body>
</html>
