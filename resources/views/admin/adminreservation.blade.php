<x-app-layout>
</x-app-layout>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation</title>

    @include('admin.links.admincss')
</head>

<body>
    <div class="container-scroller">
        @include('admin.navbar')

        <div class="container py-4" style="background-color: #000000">
            <div class="container mt-6 ">
                <h1 class="text-center mb-4 text-white">Reservations : </h1>
                <div class="table-responsive" style="padding-left: 2rem">
                <table class="table table-bordered table-dark text-center">
                    <thead class="text-white">
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Date</th>
                            <th scope="col">Time</th>
                            <th scope="col">Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $data)
                            <tr>
                                <td>{{ $data->name }}</td>
                                <td>{{ $data->email }}</td>
                                <td>{{ $data->phone }}</td>
                                <td>{{ $data->date }}</td>
                                <td>{{ $data->time }}</td>
                                <td>{{ $data->message }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
        </div>
        @include('admin.links.adminjs')
    </div>
</body>

</html>
