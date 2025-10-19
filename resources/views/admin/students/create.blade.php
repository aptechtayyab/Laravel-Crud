@extends('admin.layout.master')

@section('admin-content')
    <div class="container">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Create Student Record</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('createstudent') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="" class="form-label">Profile Picture</label>
                        <input type="file" class="form-control" name="profile_pic">
                        @error('profile_pic')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Student Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter Student Name">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Student Age</label>
                        <input type="number" class="form-control" name="age" placeholder="Enter Student Age">
                        @error('age')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Gender</label>
                        <br>
                        <input type="radio" name="gender" id="male" value="male">
                        <label for="male">Male</label>
                        <input type="radio" name="gender" id="female" value="female">
                        <label for="female">Female</label>
                          @error('gender')
            <span class="text-danger">{{ $message }}</span>
        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <input type="submit" value="Create Student" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
