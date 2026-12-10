
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Project</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #e5e7eb;
        }

        img {
            width: 65px;
            height: 55px;
            object-fit: contain;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA PROJECT</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Logo</th>
                <th>Customer</th>
                <th>Project</th>
                <th>Product</th>
                <th>Lokasi</th>
                <th>Tahun</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($projects as $project)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    @if ($project->Logo && file_exists(public_path($project->Logo)))
                        <img src="{{ public_path($project->Logo) }}">
                    @else
                        -
                    @endif
                </td>

                <td>{{ $project->Customer }}</td>
                <td>{{ $project->Project }}</td>
                <td>{{ $project->Product }}</td>
                <td>{{ $project->Lokasi }}</td>
                <td>{{ $project->Tahun }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
