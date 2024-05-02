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
                    <form action="{{ route('update', $data->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Title :</label>
                            <input type="text" class="form-control" name="title" value="{{ $data->title }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label text-white">Price :</label>
                            <input type="num" class="form-control" name="price" value="{{ $data->price }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label text-white">Description</label>
                            <input type="text" name="description" class="form-control"
                                value="{{ $data->description }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="oldImage" class="form-label text-white">old Image :</label>
                            <img  src="/foodimage/{{ $data->image }}" class="img-fluid">
                        </div>
                        <div class="mb-3">
                            <label for="newImage" class="form-label text-white">New Image :</label>
                            <input type="file" class="form-control" name="image" required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Edit</button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>
    @include('admin.links.adminjs')

</body>

</html>
