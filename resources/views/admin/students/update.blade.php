@extends('admin.layout.master')

@section('admin-content')
    <div class="container">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Update Student Record</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('updateStudent') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $student->id }}">
                    <div class="form-group">
                        <label for="" class="form-label">Profile Picture</label>
                        <br>
                        <img src="{{ asset("storage/uploads/".$student->profile_pic) }}" width="200" class="p-3" alt="">
                        <input type="file" class="form-control" name="profile_pic">
                        @error('profile_pic')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Student Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter Student Name" value="{{ $student->name }}">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Student Age</label>
                        <input type="number" class="form-control" name="age" placeholder="Enter Student Age" value="{{ $student->age }}">
                        @error('age')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Gender</label>
                        <br>
                        <input type="radio" name="gender" id="male" value="male" {{ $student->gender == "male" ? "checked" : "" }}>
                        <label for="male">Male</label>
                        <input type="radio" name="gender" id="female" value="female" {{ $student->gender == "female" ? "checked" : "" }}>
                        <label for="female">Female</label>
                        @error('gender')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <input type="submit" value="Update Student" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
