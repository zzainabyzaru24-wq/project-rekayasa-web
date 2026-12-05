
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Projects</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #212529;
            color: white;
            padding: 10px;
            text-align: center;
        }

        td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        .center {
            text-align: center;
        }

        .gambar {
            width: 75px;
            height: 55px;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA PROJECTS</h2>
    <p>Data Project Portfolio</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul Project</th>
                <th>Deskripsi</th>
                <th>Teknologi</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($projects as $project)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td class="center">
                        @if ($project->image && file_exists(storage_path('app/public/' . $project->image)))
                            <img
                                src="{{ storage_path('app/public/' . $project->image) }}"
                                class="gambar"
                            >
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $project->title }}</td>
                    <td>{{ $project->description }}</td>
                    <td>{{ $project->teknologi }}</td>
                    <td class="center">{{ $project->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
