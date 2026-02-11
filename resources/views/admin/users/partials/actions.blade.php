<div class="dropdown">
    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton{{$data->id}}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-cog"></i> {{__('Actions')}}
    </button>
    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{$data->id}}">
        @can('update', \App\Models\User::class)
        <li>
            <a class="dropdown-item" href="javascript:void(0)" onclick="openModalEdit({{$data}})">
                <i class="fa fa-edit text-info"></i> {{__('Edit')}}
            </a>
        </li>
        @endcan
        <li>
            <a class="dropdown-item" href="javascript:void(0)" onclick="openModalNotification({{$data->id}})">
                <i class="fa fa-paper-plane text-success"></i> {{__('Send notification')}}
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="javascript:void(0)" onclick="openModalNotes({{$data}})">
                <i class="fa fa-sticky-note-o text-secondary"></i> {{__('Add comment')}}
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="javascript:void(0)" onclick="openModalVerify({{$data}})">
                <i class="fa fa-check-circle text-primary"></i> {{ $data->isCurrentlyVerified() ? __('Verified') : __('Verify')}}
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li id="changeFollowUp{{$data->id}}">
            @if($data->follow_up == 1)
                <a class="dropdown-item" href="javascript:void(0)" onclick="changeFollowUp({{$data->id}})">
                    <i class="fa fa-user text-danger"></i> {{__('Remove from review')}}
                </a>
            @else
                <a class="dropdown-item" href="javascript:void(0)" onclick="changeFollowUp({{$data->id}})">
                    <i class="fa fa-user text-success"></i> {{__('Add to review')}}
                </a>
            @endif
        </li>
        <li id="changeStatus{{$data->id}}">
            @if($data->active == 1)
                <a class="dropdown-item" href="javascript:void(0)" onclick="changeStatus({{$data->id}})">
                    <i class="fa fa-window-close text-danger"></i> {{__('Deactivate')}}
                </a>
            @else
                <a class="dropdown-item" href="javascript:void(0)" onclick="changeStatus({{$data->id}})">
                    <i class="fa fa-check text-success"></i> {{__('Activate')}}
                </a>
            @endif
        </li>
        @can('delete', \App\Models\User::class)
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="if (confirm('Are you sure? It will delete the data permanently!')) { MakeAction({{$data->id}}) }">
                <i class="fa fa-trash"></i> {{__('Delete')}}
            </a>
            <form id="destroy{{ $data->id }}" class="d-none" action="{{ route('admin.users.destroy', $data->id) }}" >
                @csrf
                @method('DELETE')
            </form>
        </li>
        @endcan
    </ul>
</div>
