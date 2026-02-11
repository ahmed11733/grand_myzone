@can('delete', \App\Models\Story::class)
<button id="delete" class="btn btn-danger btn-sm mt-1" onclick="
    event.preventDefault();
    if (confirm('Are you sure? It will delete the data permanently!')) {
        MakeAction({{$data->id}})
    }
    ">
    <i class="fa fa-trash"></i> Delete
    <form id="destroy{{ $data->id }}" class="d-none" action="{{ route('admin.stories.destroy', $data->id) }}" method="POST">
        @csrf
        @method('delete')
    </form>
</button>
@endcan
