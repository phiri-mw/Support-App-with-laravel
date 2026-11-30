@extends('tickets.home')

@section('content')
<div class="container bg-blue">
    <h4>Please fill in the form below to open a new ticket</h4>
    <div class="container m-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="container">
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="name@example.com" value="{{ old('email') }}" required>
                    <label for="floatingEmail">Email address</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" name="full_name" class="form-control" id="floatingName" placeholder="Full Name" value="{{ old('full_name') }}">
                    <label for="floatingName">Enter Your full Name</label>
                </div>

                <div>
                    <label for="phone_number">Phone Number</label>
                    <input type="tel" name="phone_number" id="phone_number" class="form-control" value="{{ old('phone_number') }}" required>
                </div>
            </div>
            <br>
            <div class="container">
                <p><strong>Help Topic</strong></p>
                <select name="category_id" class="form-select form-select-sm" aria-label="Help Topic">
                    <option value="" selected disabled>Open this select menu</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            
                <br>
                <div class="mb-4">
                    <textarea name="summary" class="form-control form-control-sm" placeholder="Issue summary" rows="8">{{ old('summary') }}</textarea>
                </div>
                <br>
            </div>

            <div class="mb-3">
                <input type="file" name="my_file" class="form-control form-control-sm" aria-label="Small file input example" required>
            </div> 

            <button type="submit" class="btn btn-success">
                Create
            </button>
        </form>
    </div>
</div>
@endsection
