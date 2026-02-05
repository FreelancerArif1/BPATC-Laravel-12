@extends('backend.include.app')
@section('title', 'Researches | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <style>
        .profile_image_input--container {
            height: 200px;
        }

        .profile_picture_edit_icon--container {
            width: 24px;
            height: 24px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .select2-container--default .select2-selection--multiple {
            height: 37.6px !important;
        }
        .select2-container .select2-search--inline .select2-search__field {
            height: unset !important;
        }
        .select2-selection__rendered {
            line-height: 25px !important;
        }
        .select2-container .select2-selection--multiple .select2-selection__rendered {
            display: inline-block;
        }
        #btnSuboption {
            display: none; /* Initially hide the button */
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">Resource setup create</h4>
        <div class="">
            <div class="container">
                <div class="row">
                    <form id="custom-options-form" action="{{ route('admin.job.custom.options.setup.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="col-sm-12">
                            <div class="server_side_error" role="alert">
                            </div>
                        </div>
                        <div class="card p-2">
                            <div class="row p-4">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="year" class="text-gray-700 fw-medium form-label">Year</label>
                                        <span style="color: red">*</span>
                                        <select name="year" id="year" class="form-control" required>
                                            <option value="" disabled selected>Please select year</option>
                                            @if (isset($available_years))
                                                @foreach($available_years as $option)
                                                    <option value="{{ $option->year }}">{{ $option->year }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="ancestor_custom_option_code" class="text-gray-700 fw-medium form-label">Option</label><span style="color: red">*</span>
                                        <select name="ancestor_custom_option_code" id="ancestor_custom_code_topic" class="form-control" required>
                                            <option value="" disabled selected>Please select option</option>
                                            @if (isset($distinct_values))
                                                @foreach($distinct_values as $option)
                                                    <option value="{{ $option->id }}">{{ $option->value }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="text-gray-700 fw-medium form-label">Please select option</label><span style="color: red">*</span>
                                        <select name="custom_option_code" class="form-control" id="custom_option_code">
                                            <option value="">Select a option first</option>
                                        </select>
                                    </div>
                                </div>
                                {{-- topic button --}}
                                <div class="col-md-2 mt-2">
                                    <div class="form-group mt-4">
                                        <button type="button" class="btn btn-primary btn-remove ms-3" id="addNewOptions"><i class="fa-solid fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="child_options_area">
                            
                        </div>

                        <div class="col-lg-12">
                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-primary">Add Setup</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function(){
            $(document).on('change', '#ancestor_custom_code_topic', function(){
                let ancestor_custom_code_topic = $(this).val();
                let year = $('#year').val();
                if(year == ''){
                    alert('Please select date first.');
                }else{
                    $.ajax({
                        url: "{{ route('admin.get.child.resource') }}",
                        type: "get",
                        data: {
                            id: ancestor_custom_code_topic,
                            year: year,
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 200) {
                                let options = [];
                                response.data.forEach(element => {
                                    options.push('<option value="'+element.id+'">'+element.name+'</option>');
                                });
                                $('#custom_option_code').empty();
                                $('#custom_option_code').html('<option value="">Select option</option>'+ options)
                            } else {
                                $.toast({
                                    heading: 'Error',
                                    text: 'No data found!',
                                    position: 'top-center',
                                    icon: 'error'
                                })
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('AJAX Error:', status, error);
                        }
                    });
                }
            })

            $(document).on('click', '#addNewOptions', function(){
                let ancestor_custom_code_topic = $('#ancestor_custom_option_code').val();
                let year = $('#year').val();
                let custom_option_code = $('#custom_option_code').val();

                if(ancestor_custom_code_topic == '' && custom_option_code == '' && year == ''){
                    alert('Please select required data first.');
                }else{
                    $.ajax({
                        url: "{{ route('admin.general.child.options') }}",
                        type: "get",
                        data: {
                            id: ancestor_custom_code_topic,
                            year: year,
                            custom_option_code: custom_option_code,
                        },
                        dataType: "html",
                        success: function(response) {
                            $('.child_options_area').append(response);
                        },
                        error: function(xhr, status, error) {
                            alert('AJAX Error:', status, error);
                        }
                    });
                }
            })

            $(document).on('click', '.sub_option_title_add_btn', function(){
                let btn = $(this);
                let main_html = btn.closest('.row').clone();
                main_html.find('.sub_option_title_add_btn')
                    .removeClass('sub_option_title_add_btn btn-primary')
                    .addClass('sub_option_title_remove_btn btn-danger')
                    .html('<i class="fa-solid fa-minus"></i>');

                main_html.insertAfter(btn.closest('.row'));
            })

            $(document).on('click', '.sub_option_title_remove_btn', function() {
                $(this).closest('.row').remove();
            });

            $('#custom-options-form').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let method = form.attr('method');
                let formData = form.serialize();

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    success: function(response) {
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            position: 'top-center',
                            icon: 'success'
                        });
                        window.location.href = '{{ route('admin.job.custom.options.setup.all') }}';
                    },
                    error: function(response) {
                        // Handle error response
                        let errors = response.responseJSON.errors;
                        let errorMessage = '';
                        for (let key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessage += errors[key][0] + '\n';
                            }
                        }
                        // alert('Error: \n' + errorMessage);
                        $.toast({
                            heading: 'Error',
                            text: errorMessage,
                            position: 'top-center',
                            icon: 'error'
                        })
                    }
                });
            });
        })
    </script>
@endsection
