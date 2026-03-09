@extends('layouts.layout')

@section('todolist')
<div class="container mt-4">
  <!-- Search Bar -->
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Type here" aria-label="Task input">
        <button class="btn btn-success" type="button">Add</button>
      </div>
    </div>
  </div>
        
        <!-- Task List -->
  <div class="mt-4">
    <div class="container">
      <div class="row">
                    
        <!-- Task 1 -->
        <div class="alert alert-light d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-1">Task 1</h5>
          </div>
          
          <div>
            <button class="btn btn-sm btn-secondary" title="View">View</button>
            <button class="btn btn-sm btn-warning" title="Edit">Edit</button>
            <button class="btn btn-sm btn-success" title="Done">Done</button>
          </div>
        </div>

        <!-- Task 2 -->
        <div class="alert alert-light d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-0">Task 2</h5>
          </div>
        <div>
          <div>
              <button class="btn btn-sm btn-secondary" title="View">View</button>
              <button class="btn btn-sm btn-warning" title="Edit">Edit</button>
              <button class="btn btn-sm btn-success" title="Done">Done</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection