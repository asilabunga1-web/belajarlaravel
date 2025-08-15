@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Supplier</h3>

        <table class="table table-striped">
        <tbody>
            <tr>
                <th width="25%">ID</th>
                <th width="10px">:</th>
                <td>{{$supplier->id}}</td>
            </tr>
            
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{$supplier->name}}</td>
            </tr>

            <tr>
                <th width="25%">Address</th>
                <th width="10px">:</th>
                <td>{{$supplier->address}}</td>
            </tr>

            <tr>
                <th width="25%">Province</th>
                <th width="10px">:</th>
                <td>{{$supplier->province}}</td>
            </tr>

            <tr>
                <th width="25%">City</th>
                <th width="10px">:</th>
                <td>{{$supplier->city}}</td>
            </tr>

            <tr>
                <th width="25%">Postcode</th>
                <th width="10px">:</th>
                <td>{{$supplier->postcode}}</td>
            </tr>

            <tr>
                <th width="25%">Phone</th>
                <th width="10px">:</th>
                <td>{{$supplier->phone}}</td>
            </tr>

            <tr>
                <th width="25%">Fax</th>
                <th width="10px">:</th>
                <td>{{$supplier->fax}}</td>
            </tr>

            <tr>
                <th width="25%">Created At</th>
                <th width="10px">:</th>
                <td>{{\Carbon\Carbon::parse($supplier->created_at)->isoFormat('DD/MM/Y HH:MM')}}</td>
            </tr>

            <tr>
                <th width="25%">Updated At</th>
                <th width="10px">:</th>
                <td>{{\Carbon\Carbon::parse($supplier->updated_at)->isoFormat('DD/MM/Y HH:MM')}}</td>
            </tr>

        </tbody>
        </table>
        <div class="mt-3"></div>
            <a href="{{ route('suppliers.index') }}" class="btn btn-primary">Back</a>
            <a href="{{ route('suppliers.edit',$supplier->id) }}" class="btn btn-secondary">Edit</a>
            
        </div>
    </div>
@endsection