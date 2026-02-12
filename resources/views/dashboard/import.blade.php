@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Import Excel</div>

                <div class="border p-4 ">
                    <form action="dashboard/import" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3 border p-4">
                            <label for="file">Choose Excel file</label> <br>
                            <input type="file" id="file" name="file"> <br>
                            <button type="submit" class="btn btn-primary">Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
