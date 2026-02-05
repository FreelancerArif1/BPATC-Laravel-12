@extends('backend.include.app')
@section('title', 'Call for notice setup | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
@endsection
@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">Call for notice setup of:  <small class="fs-sm">{{ $job->title }}</small></h4>

        <div class="card p-4">
            <form id="createForm" action="{{ route('admin.job.call.for.notice.store', $job->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="col-sm-12">
                    <div class="server_side_error" role="alert">

                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="year" class="text-gray-700 fw-medium form-label">Year</label>
                            <span style="color: red">*</span>
                            <select name="year" id="year" class="form-control" required>
                                <option value="" selected>Please select year</option>
                                @if (isset($years))
                                    @foreach($years as $option)
                                        <option value="{{ $option->year }}">{{ $option->year }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                            <label for="serial_code" class="text-gray-700 fw-medium form-label">Serial No</label>
                            <span style="color: red">*</span>
                            <input type="text" name="serial_code" id="serial_code" class="form-control"
                            placeholder="Enter serial" required>
                        </div>
                    </div>

                    <div class="col-lg-10 generated_html_area" >

                    </div>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            // issue for this .select2
            // $('.select2').select2();

            $(document).on('change', '#year', function(){
                let year = $('#year').val();
                if (year == '') {
                    alert('Please select date');
                }else{
                    $.ajax({
                        url: "{{ route('admin.get.child.options') }}",
                        type: "get",
                        data: {
                            year: year,
                        },
                        dataType: "html",
                        success: function(response) {
                            $('.generated_html_area').empty();
                            $('.generated_html_area').html(response);
                            // $('.child_option_area').append(response);
                        },
                        error: function(xhr, status, error) {
                            alert('AJAX Error:', status, error);
                        }
                    });
                }
            })
        })
        
    </script>
@endsection
