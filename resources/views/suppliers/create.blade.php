@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Add New Supplier</h3>

        
        <div class="row">
            <div class="col-md-6">
                <div class="card card-body">
                    <form action="{{ route('suppliers.store') }}" method="POST">
                        @csrf

                        <div class="for group mb-3">
                            <label for="name" class="form-table">Name</label>
                            <input type="text" name="name" id="name" class="form-control"/>

                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="address">Address</label>
                            <textarea name="address" id="address" class="form-control"></textarea>
                            @error('address')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="for group mb-3">
                            <label for="province" class="form-table">Province</label>
                            <input type="text" name="province" id="province" class="form-control"/>

                            @error('province')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="for group mb-3">
                            <label for="city" class="form-table">City</label>
                            <input type="text" name="city" id="city" class="form-control"/>

                            @error('city')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="for group mb-3">
                            <label for="postcode" class="form-table">Postcode</label>
                            <input type="text" name="postcode" id="postcode" class="form-control"/>

                            @error('postcode')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="for group mb-3">
                            <label for="phone" class="form-table">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control"/>

                            @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="for group mb-3">
                            <label for="fax" class="form-table">Fax</label>
                            <input type="text" name="fax" id="fax" class="form-control"/>

                            @error('fax')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
