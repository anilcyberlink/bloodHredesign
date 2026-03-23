@extends('admin.master')
@section('title', Request::segment(2))
@section('breadcrumb')
@endsection
@section('content')

    <section id="" class="table-layout animated fadeIn">
        <!-- begin: .tray-center -->
        <div class="">
            <h4>Contact Inquiry List</h4>
            <!-- recent orders table -->
            <div class="panel">
                <div class="panel-body pn">
                    <div class="table-responsive">
                        <table class="table admin-form table-striped dataTable" id="datatable3">
                            <thead>
                                <tr class="bg-light">
                                    <th class="text-center" style="width:5%;">SN</th>
                                    <th style="width:20%;">Personal Detail</th>
                                    <th style="width:10%;">Contact Detail</th>
                                    <th style="width:20%;">Subject</th>
                                    <th style="width:40%;">Message</th>
                                    <th style="width:5%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($data as $row)
                                    <tr class="id{{$row->id}}">
                                        <td class="text-center">
                                            {{$loop->iteration}}
                                        </td>
                                        <td style="width:20%;">
                                            <strong>{{ ucfirst($row->full_name) }}</strong><br>
                                            {{$row->address}}
                                        </td>
                                        <td style="width:10%;">
                                            {{$row->email}} <br>
                                            {{$row->phone}}
                                        </td>
                                        <td style="width:20%;"> {{$row->subject}} </td>
                                        <td style="width:40%;"><textarea rows="4" style="width:100%; box-sizing:border-box;" readonly>{{$row->message}}
                                            </textarea>
                                        </td>

                                        <td style="width:5%;">
                                            <a href="{{ route('inquiry-delete', $row->id) }}"
                                            onclick="return confirm('Confirm Delete?')">
                                            Delete
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- end: .tray-center -->
    </section>

@endsection

@section('libraries')
    <!-- Datatables -->
    <script src="{{asset(env('PUBLIC_PATH'))}}vendor/plugins/datatables/media/js/jquery.dataTables.js"></script>

    <!-- Datatables Tabletools addon -->
    <script
        src="{{asset(env('PUBLIC_PATH'))}}vendor/plugins/datatables/extensions/TableTools/js/dataTables.tableTools.min.js"></script>

    <!-- Datatables ColReorder addon -->
    <script
        src="{{asset(env('PUBLIC_PATH'))}}vendor/plugins/datatables/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>

    <!-- Datatables Bootstrap Modifications  -->
    <script src="{{asset(env('PUBLIC_PATH'))}}vendor/plugins/datatables/media/js/dataTables.bootstrap.js"></script>
    <script type="text/javascript">

        /************/
        $('#datatable3').dataTable({
            "aoColumnDefs": [{
                'bSortable': true,
                'aTargets': [-1]

            }],
            "oLanguage": {
                "oPaginate": {
                    "sPrevious": "Previous",
                    "sNext": "Next"
                }
            },
            "iDisplayLength": 50,
            "aLengthMenu": [
                [5, 10, 25, 50, -1],
                [5, 10, 25, 50, "All"]
            ],
            "sDom": '<"dt-panelmenu clearfix"Tfr>t<"dt-panelfooter clearfix"ip>',
            "oTableTools": {
                "sSwfPath": "{{asset(env('PUBLIC_PATH'))}}vendor/plugins/datatables/extensions/TableTools/swf/copy_csv_xls_pdf.swf"
            }
        });

    </script>

@endsection
