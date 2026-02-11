<div id="changeStatus">
    @if($data->active == 1)
        <button class='btn btn-danger mt-1' onclick="changeStatus({{$data->id}})" >
            <i class="fa fa-window-close"></i> Deactivate
        </button>
    @else
        <button class='btn btn-success mt-1' onclick="changeStatus({{$data->id}})" >
            <i class="fa fa-check"></i> Activate
        </button>
    @endif
</div>
@can('update', 'Admin')
<button type="button" class="btn btn-info btn-sm mt-1" onclick="openModalEdit({{$data}})">
    <i class="fa fa-edit"></i> {{__('Edit')}}
</button>
@endcan
<br>
@can('delete', 'Admin')
<button id="delete" class="btn btn-danger btn-sm mt-1" onclick="
    event.preventDefault();
    if (confirm('Are you sure? It will delete the data permanently!')) {
        MakeAction({{$data->id}})
    }
    ">
    <i class="fa fa-trash"></i> {{__('Delete')}}
    <form id="destroy{{ $data->id }}" class="d-none" action="{{ route('admin.admins.destroy', $data->id) }}" method="POST">
        @csrf
        @method('delete')
    </form>
</button>
@endcan
