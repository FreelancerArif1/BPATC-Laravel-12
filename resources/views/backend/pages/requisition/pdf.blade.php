<div class="container-fluid px-4">


    <div class="card my-2">
        <div class="card-body">
            <section>
                <div class="text-center">
                    <img src="{{ Helper::getSettings('site_logo') ? asset('uploads/settings/' . Helper::getSettings('site_logo')) : asset('assets/img/no-img.jpg') }}"
                        alt="HMS" style="height: 100px;" class="img-fluid">
                    <p class="mt-2">বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র</p>
                    <p>সাভার, ঢাকা - ১৩৪৩</p>
                    <p>www.bpatc.gov.bd</p>
                </div>
            </section>
            <br>
            <table class="table">
                <tr>
                    <th>Serial No</th>
                    <td>{{ $requisition->requisition_no }}</td>
                </tr>
                <tr>
                    <th>User</th>
                    <td>{{ $requisition->user->name }}</td>
                </tr>
                <tr>
                    <th>Item</th>
                    {{-- <td>{{ $requisition->itemStock->itemcategory->name ?? 'N/A'}}</td> --}}
                    <td>
                        @if (!empty($requisition->itemStock->itemcategory->name))
                            {{ $requisition->itemStock->itemcategory->name }}
                        @elseif (!empty($requisition->document_upload))
                            <a href="{{ asset('uploads/files/' . $requisition->document_upload) }}" download>
                                Download Document
                            </a>
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Quantity</th>
                    {{-- <td>{{ $requisition->quantity ?? 'N/A'}}</td> --}}
                    <td>
                        @if (!empty($requisition->quantity))
                            {{ $requisition->quantity }}
                        @elseif (!empty($requisition->document_query))
                            {{$requisition->document_query }}

                        @else
                            N/A
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Type</th>
                    <td>{{ $requisition->requisition_type }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ $requisition->status == 0 ? 'Pending' : 'Approved' }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $requisition->description }}</td>
                </tr>
                <!-- Add other fields as needed -->
            </table>
        </div>
    </div>
</div>