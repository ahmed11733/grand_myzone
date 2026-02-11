<button id="delete" class="btn btn-danger btn-sm mt-1" onclick="
    event.preventDefault();
    if (confirm('Are you sure? It will delete the data permanently!')) {
        MakeAction({{$data->id}})
    }
    ">
    <i class="fa fa-trash"></i> {{__('Delete')}}
    <form id="destroy{{ $data->id }}" class="d-none" action="{{ route('admin.messages.destroy', $data->id) }}" method="POST">
        @csrf
        @method('delete')
    </form>
</button>
