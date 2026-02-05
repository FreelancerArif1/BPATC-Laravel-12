@extends('backend.include.app')
@section('title', 'Equipment Show| ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('content')

<div class="container-fluid px-4">
    <h4 class="mt-2">Maintenance Approval View</h4>
    <div class="text-end">
        <a href="{{route('admin.equipments.stock.index')}}" class="btn btn-primary">Back</a>
    </div>
    <div class="card my-2">
        <div class="card-body">
            <table class="table">
                <tr>
                    <th>Serial No</th>
                    <td>{{ $equipments->serial_no }}</td>
                </tr>
                <tr>
                    <th>User</th>
                    <td>{{ $equipments->user->name }}</td>
                </tr>
                <tr>
                    <th>Item</th>
                    <td>{{ $equipments->itemStock->item->name ?? 'N/A'}}</td>
                </tr>
                <tr>
                    <th>Quantity</th>
                    <td>{{ $equipments->quantity ?? 'N/A'}}</td>
                </tr>
                <tr>
                    <th>Type</th>
                    <td>{{ $equipments->type }}</td>
                </tr>
                <tr>
                    <th>Item Serial</th>
                    <td>{{ $equipments->multiplestockItems->itemStock->item->name  }}- {{ $equipments->multiplestockItems->item_number }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $equipments->description }}</td>
                </tr>
                <!-- Add other fields as needed -->
            </table>
        </div>
    </div>
</div>
@endsection
