<x-app-layout>
</x-app-layout>

<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.links.admincss')
</head>

<body>
    <div class="container-scroller">
        @include('admin.navbar')
        <div class="container py-4 text-light" style="background-color: #000000">
            <div class="table-responsive" style="padding-left: 3rem">
                <div>
                    <h1 class="table-dark">Users :</h1>
                </div>
                <table class="table table-bordered table-dark text-center">
                    <thead class="table-dark ">
                        <tr class="text-center ">
                            <th>Name</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($data as $user)
                            <tr class="text-center">
                                <td class="text-white">{{ $user->name }}</td>
                                <td class="text-white">{{ $user->email }}</td>
                                @if ($user->usertype == '0')
                                    <td class="col-2">
                                        <a href="{{ route('deleteuser', $user->id) }}"
                                            class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                @else
                                    <td>
                                        <button type="button" class="btn btn-secondary btn-sm" disabled>Not
                                            Allowed</button>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{$data->links()}}
            </div>
        </div>


        @include('admin.links.adminjs')
</body>

</html>
