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
                    <h1 class="text-white">Add Food :</h1>

                    <form action="{{ route('upload') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label text-white">Title :</label>
                            <input type="text" class="form-control" name="title" placeholder="Write a title"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label text-white">Price :</label>
                            <input type="number" class="form-control" name="price" placeholder="Write a price"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label text-white">Image :</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label text-white">Description :</label>
                            <input type="text" name="description" class="form-control"
                                placeholder="Write a little description about it" required>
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
                                    <th scope="col">Food Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @foreach ($data as $item)
                                    <tr>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->price }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td style="width: 2rem"><img src="/foodimage/{{ $item->image }}"
                                                class="img-fluid"></td>
                                        <td style="width: 4rem">
                                            <a href="{{ route('editemenu', $item->id) }}"
                                                class="btn btn-primary">Edit</a>
                                            <a href="{{ route('deletemenu', $item->id) }}"
                                                class="btn btn-danger">Delete</a>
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
    </div>

    @include('admin.links.adminjs')

</body>

</html>
