<x-app-layout>
</x-app-layout>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Orders</title>


    @include('admin.links.admincss')
</head>

<body>
    <div class="container-scroller">
        @include('admin.navbar')

        <div class="container text-light " style="background-color: #000000">
            <h1 class="text-center">Customer Orders :</h1>

            <form action="{{ route('search') }}" method="get" class="text-center d-flex justify-content-center mb-3">
                @csrf
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control">
                </div>
                <div >
                    <button type="submit" class="btn btn-success">Search</button>
                </div>
            </form>

            <div class="table-responsive" style="padding-left: 2rem">
                <table class="table table-bordered table-dark text-center" >
                    <thead>
                        <tr class="text-white">
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Foodname</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->address }}</td>
                                <td>{{ $item->foodname }}</td>
                                <td>{{ $item->price }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->price * $item->quantity }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                {{ $data->links() }}
            </div>
        </div>
    </div>








    @include('admin.links.adminjs')
</body>

</html>
