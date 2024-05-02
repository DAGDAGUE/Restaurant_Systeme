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
        <div class="container py-4" style="background-color: #000000">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <h1 class="text-white">Add chefs :</h1>
                    <form action="{{ route('uploadchef') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Name :</label>
                            <input type="text" class="form-control " id="name" name="name"
                                placeholder="Enter name" required>
                        </div>
                        <div class="mb-3">
                            <label for="speciality" class="form-label text-white">Speciality :</label>
                            <input type="text" class="form-control" id="speciality" name="speciality"
                                placeholder="Enter the speciality" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label text-white">Image :</label>
                            <input type="file" class="form-control" id="image" name="image" required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Add</button>
                        </div>
                    </form>
                </div>
            </div>


        <div class="row mt-4">
            <div class="col-md-12 d-flex justify-content-center">
                <div class="table-responsive">
                    <table class="table table-dark table-striped table-bordered" style="width: 50rem">
                        <thead class="text-center">
                            <tr>
                                <th scope="col">Chef Name</th>
                                <th scope="col">Speciality</th>
                                <th scope="col">Image</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($data as $data)
                                <tr>
                                    <td>{{ $data->name }}</td>
                                    <td>{{ $data->speciality }}</td>
                                    <td class="d-flex justify-content-center"><img src="/chefimage/{{ $data->image }}" class="img-fluid"></td>
                                    <td style="width: 2rem">
                                        <a href="{{ route('editechef', $data->id) }}"
                                            class="btn btn-primary btn-sm me-2">Edit</a>
                                        <a href="{{ route('deletechef', $data->id) }}"
                                            class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>



    </div>
    @include('admin.links.adminjs')

</body>

</html>
