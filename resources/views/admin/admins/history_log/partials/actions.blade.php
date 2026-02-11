<button type="button" class="btn btn-primary btn-sm" onclick="openModalViewDetails({{$data}})">
    <i class="fa fa-eye"></i> {{__('View details')}}
</button>
@can('delete', 'Admin')
<button id="delete" class="btn btn-danger btn-sm mt-1" onclick="
    event.preventDefault();
    if (confirm('Are you sure? It will delete the data permanently!')) {
        MakeAction({{$data->id}})
    }
    ">
    <i class="fa fa-trash"></i> {{__('Delete')}}
    <form id="destroy{{ $data->id }}" class="d-none" action="{{ route('admin.admins.destroyHistoryLog', $data->id) }}" method="POST">
        @csrf
        @method('delete')
    </form>
</button>
@endcan
