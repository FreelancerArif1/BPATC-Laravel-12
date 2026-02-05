@extends('backend.include.app')
@section('title', 'Requisition Show| ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('content')

<div class="container-fluid px-4">
    <h4 class="mt-2">Item Stock View</h4>
    <div class="text-end">
        <a href="{{route('admin.items.stock.index')}}" class="btn btn-primary">Back</a>
    </div>
    <div class="card my-2">
        <div class="card-body">
            <table class="table">
                <tr>
                    <th>Serial No</th>
                    <td>{{ $ItemStock->serial_no }}</td>
                </tr>
                <tr>
                    <th>User</th>
                    <td>{{ $ItemStock->user->name }}</td>
                </tr>
                <tr>
                    <th>Item</th>
                    <td>{{ $ItemStock->itemStock->item->name ?? 'N/A'}}</td>
                </tr>
                <tr>
                    <th>Quantity</th>
                    <td>{{ $ItemStock->quantity ?? 'N/A'}}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $ItemStock->description }}</td>
                </tr>
                <!-- Add other fields as needed -->
            </table>
        </div>
    </div>
</div>
@endsection
