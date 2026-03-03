@extends('layouts.app')

@section('content')

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Add Task</h3>
    </div>
    <form action="{{ route('tasks.store') }}" method="POST" id="formId">
        @csrf
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-4">
                    <label>Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="title" placeholder="Enter Titile" required>
                    @error('title')
                        <span style="color: red;">{{ $message }}</span><br>
                    @enderror	
                </div>
                <div class="form-group col-md-4">
                    <label for="status">Satus <span class="text-danger">*</span> </label>
                    <select  class="form-control" name="status" required>
                        <option value="1">Pending</option>
                        <option value="2">Completed</option>
                    </select>
                    @error('status')
                        <span style="color: red;">{{ $message }}</span><br>
                    @enderror	
                </div>
                <div class="form-group col-md-4">
                    <label>Due Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="due_date" required>
                    @error('due_date')
                        <span style="color: red;">{{ $message }}</span><br>
                    @enderror	
                </div>
                <div class="form-group col-md-12">
                    <label>Description</label>
                    <textarea class="form-control" name="description" placeholder="Enter Description"></textarea>
                    @error('description')
                        <span style="color: red;">{{ $message }}</span><br>
                    @enderror	                
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>

@endsection
