@extends('admin.admin_master')
@section('admin')
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<div class="page-content">
<div class="container-fluid">

<div class="row">
<div class="col-12">
    <div class="card">
        <div class="card-body">

            <h4 class="card-title">Edit Unit Page </h4><br><br>
            
  

            <form method="post" action="{{ route('unit.update') }}" id="myForm" >
                @csrf

            <input type="hidden" name="id" value="{{ $unit->id }}">
            <div class="row mb-3">
                <label for="name" class="col-sm-2 col-form-label">Unit Name </label>
                <div class="form-group col-sm-10">
                    <input id="name" name="name" value="{{ old('name', $unit->name) }}" class="form-control @error('name') is-invalid @enderror" type="text">
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <!-- end row --> 

            <div class="row mb-3">
                <label for="status" class="col-sm-2 col-form-label">Status</label>
                <div class="form-group col-sm-10">
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                        <option value="1" {{ (string) old('status', $unit->status) === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (string) old('status', $unit->status) === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

        
<input type="submit" class="btn btn-info waves-effect waves-light" value="Update Unit">
            <a href="{{ route('unit.all') }}" class="btn btn-light">Cancel</a>
            </form>
             
           
           
        </div>
    </div>
</div> <!-- end col -->
</div>
 


</div>
</div>

<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                name: {
                    required : true,
                }, 
                 
            },
            messages :{
                name: {
                    required : 'Please Enter Your Name',
                },
                 
            },
            errorElement : 'span', 
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
    
</script>


 
@endsection 