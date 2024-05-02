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

                    <form action="{{ route('updatechef', $data->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Name :</label>
                            <input type="text" class="form-control" id="name" name="name"
                                value="{{ $data->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="speciality" class="form-label text-white">Speciality :</label>
                            <input type="text" class="form-control" id="speciality" name="speciality"
                                value="{{ $data->speciality }}" required>
                        </div>
                        <div class="mb-2">
                            <label for="oldImage" class="form-label text-white">Old Image :</label>
                            <img src="/chefimage/{{ $data->image }}" class="img-fluid">
                        </div>
                        <div class="mb-3">
                            <label for="newImage" class="form-label text-white">New Image :</label>
                            <input type="file" class="form-control" id="image" name="image" required>
                        </div>
                        <div class="text-center" >
                            <button type="submit" class="btn btn-primary">Edit </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('admin.links.adminjs')

</body>

</html>
