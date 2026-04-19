@extends('admin.master')
@section('body')

<div class="row mt-3">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add Task Form</h4>
                <hr/>

                <h4 class="text-center text-success">{{ session('message') }}</h4>
                
                
                <form action="{{ route('task.create') }}" method="POST" enctype="multipart/form-data" class="form-horizontal p-t-20">
                      @csrf 

                                            <div class="form-group row">
                                <label class="col-sm-3 control-label">Select Category</label>
                                <div class="col-sm-9">

                                        <select name="category_id" class="form-control" required id="categoryId">
                                <option value="" disabled selected>--- Select Category ---</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>

                            </div>
                            </div>

                                 

                        <div class="form-group row">
                            <label for="" class="col-sm-3 control-label">Task Name <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="name" id="" placeholder="Task Name"/>
                            </div>
                        </div>

                        <div class="form-group row">
                        <label for="" class="col-sm-3 control-label">Task Code <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="code" id="" placeholder="Task Code"/>
                        </div>
                        </div>

                        <div class="form-group row">
                        <label for="" class="col-sm-3 control-label">Priority<span class="text-danger">*</span></label>
                        <div class="col-sm-9">
        <select name="priority" class="form-control">
            <option value="high">High</option>
            <option value="medium">Medium</option>
            <option value="low">Low</option>
        </select>
        </div>
                     </div>

                     <div class="form-group row mb-3">
    <label for="due_date" class="col-sm-3 control-label">Due Date <span class="text-secondary">(Optional)</span></label>
    <div class="col-sm-9">
        <input type="date" 
               class="form-control @error('due_date') is-invalid @enderror" 
               name="due_date" 
               id="due_date" 
               value="{{ old('due_date') }}" />
        
        @error('due_date')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
</div>
                     <div class="form-group row">
                        <label for="exampleInputuname3" class="col-sm-3 control-label">Short Description</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                
                                <textarea type="text" name="short_description" class="form-control" id="exampleInputuname3" placeholder="Task Short Description" required></textarea>
                            </div>
                        </div>
                     </div>

                      <div class="form-group row">
                        <label for="exampleInputuname3" class="col-sm-3 control-label">Long Description</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                
                                <textarea type="text" name="long_description" class="form-control summernote" id="exampleInputuname3" placeholder="Task Long Description" required></textarea>
                            </div>
                        </div>
                     </div>

                     <div class="form-group row">
                        <label class="form-label col-sm-3 control-label" for="web">Image</label>
                        <div class="col-sm-9">
                            
                            <input type="file" name="image" id="input-file-now" class="dropify" />
                        </div>
                    </div>

                     <div class="form-group row">
                        <label for="exampleInputuname3" class="col-sm-3 control-label">Feature Status</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                
                                <textarea type="text" name="feature_status" class="form-control" id="exampleInputuname3" placeholder="Feature Status" required></textarea>
                            </div>
                        </div>
                     </div>

                     

                    

                  

                    <div class="form-group row">
                        <label for="inputPassword4" class="col-sm-3 control-label">Publication Status</label>
                        <div class="col-sm-9">
                            <label class="me-3"><input type="radio" name="status" value="1" checked> Published </label>
                            <label><input type="radio" name="status" value="2"> Unpublished </label>
                        </div>
                    </div>

                    <div class="form-group row m-b-0">
                        <div class="offset-sm-3 col-sm-9">
                            <button type="submit" class="btn btn-success waves-effect waves-light text-white">Create New Product</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#categoryId').on('change', function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: '/get-subcategories/' + categoryId, 
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#subCategoryId').empty();
                        $('#subCategoryId').append('<option value="" disabled selected>--- Select Sub Category ---</option>');
                        $.each(data, function(key, value) {
                            $('#subCategoryId').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#subCategoryId').empty();
            }
        });
    });
</script>

@endsection